<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Documento;
use App\Models\Subsecao;
use App\Models\Utilizador;
use App\Support\TextoRico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class SubsecaoController extends Controller
{
    /** Inclui as imagens novas, que chegam dentro do texto. O texto em si tem um limite próprio. */
    private const REGRAS_TEXTO = ['nullable', 'string', 'max:20000000'];
    private const MAX_TEXTO = 100000;

    public function index(Request $request)
    {
        $utilizador = $request->user();
        $consulta = Subsecao::acessivelA($utilizador)->with('departamento', 'pai')->orderBy('departamento_id')->orderBy('ordem')->orderBy('nome');

        if (in_array($utilizador->perfil, ['departamento', 'chefe_departamento'], true)) {
            $consulta->where('departamento_id', $utilizador->departamento_id);
        }

        return view('subsecoes.index', ['items' => $consulta->paginate(20)]);
    }

    public function create(Request $request)
    {
        // O chefe e o administrador só criam subsecções no seu departamento.
        abort_unless($request->user()->departamento, 403);

        return $this->formulario(new Subsecao(['classificacao' => 'publico', 'ordem' => 0, 'subsecao_pai_id' => $request->integer('pai') ?: null]));
    }

    public function store(Request $request)
    {
        $utilizador = $request->user();
        abort_unless($utilizador->departamento, 403);

        [$dados, $imagens] = $this->prepararTexto($this->validar($request));
        $subsecao = Subsecao::create($dados + ['departamento_id' => $utilizador->departamento_id, 'criado_por' => $utilizador->id]);
        $this->guardarImagens($subsecao, $imagens);
        $this->auditar('subsecao.criada', $subsecao, ['nome' => $subsecao->nome]);

        return redirect()->route('subsecoes.show', $subsecao)->with('status', 'Subsecção criada.');
    }

    public function show(Request $request, Subsecao $subsecao)
    {
        $this->authorize('view', $subsecao);
        $utilizador = $request->user();

        return view('subsecoes.show', [
            'item' => $subsecao,
            'filhas' => $subsecao->filhas()->acessivelA($utilizador)->get(),
            'documentos' => Documento::acessivelA($utilizador)->where('subsecao_id', $subsecao->id)->whereNull('arquivado_em')->orderBy('titulo')->get(),
            'pessoas' => Utilizador::opcoes(Utilizador::whereIn('perfil', AutorizacaoController::PERFIS[Subsecao::class])),
            'departamentos' => Departamento::orderBy('nome')->pluck('nome', 'id'),
        ]);
    }

    public function edit(Subsecao $subsecao)
    {
        $this->authorize('update', $subsecao);

        return $this->formulario($subsecao);
    }

    public function update(Request $request, Subsecao $subsecao)
    {
        $this->authorize('update', $subsecao);

        // O perfil departamento altera apenas o conteúdo.
        $dados = $request->user()->perfil === 'departamento'
            ? $request->validate(['conteudo' => self::REGRAS_TEXTO])
            : $this->validar($request, $subsecao);

        [$dados, $imagens] = $this->prepararTexto($dados, $subsecao);
        // As imagens são gravadas antes do texto, para a página nunca apontar para ficheiros em falta.
        $this->guardarImagens($subsecao, $imagens);
        $subsecao->update($dados);
        $this->limparImagens($subsecao);

        if ($subsecao->classificacao === 'publico') {
            $subsecao->autorizacoes()->delete();
        }

        $this->auditar('subsecao.alterada', $subsecao, ['nome' => $subsecao->nome]);

        return redirect()->route('subsecoes.show', $subsecao)->with('status', 'Subsecção atualizada.');
    }

    public function destroy(Subsecao $subsecao)
    {
        $this->authorize('update', $subsecao);

        if ($subsecao->filhas()->exists() || $subsecao->documentos()->whereNull('arquivado_em')->exists()) {
            return back()->withErrors(['subsecao' => 'Move ou arquiva primeiro as subsecções e os documentos que estão aqui dentro.']);
        }

        $subsecao->delete();
        $this->auditar('subsecao.arquivada', $subsecao, ['nome' => $subsecao->nome]);

        return redirect()->route('subsecoes.index')->with('status', 'Subsecção arquivada.');
    }

    /** As imagens do texto seguem o acesso da subsecção. */
    public function imagem(Subsecao $subsecao, string $imagem)
    {
        $this->authorize('view', $subsecao);
        $caminho = $subsecao->pastaImagens().'/'.$imagem;
        abort_unless(Storage::disk('local')->exists($caminho), 404);

        return response()->file(Storage::disk('local')->path($caminho), [
            'Content-Type' => str_ends_with($imagem, '.png') ? 'image/png' : 'image/jpeg',
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /** @return array{0: array, 1: array<string, string>} dados com o texto limpo e imagens novas */
    private function prepararTexto(array $dados, ?Subsecao $subsecao = null): array
    {
        $imagens = [];

        if (array_key_exists('conteudo', $dados)) {
            try {
                $dados['conteudo'] = TextoRico::guardar($dados['conteudo'], $subsecao?->id, $imagens);
            } catch (InvalidArgumentException $erro) {
                throw ValidationException::withMessages(['conteudo' => $erro->getMessage()]);
            }

            if (mb_strlen((string) $dados['conteudo']) > self::MAX_TEXTO) {
                throw ValidationException::withMessages(['conteudo' => 'O texto é demasiado longo.']);
            }
        }

        return [$dados, $imagens];
    }

    private function guardarImagens(Subsecao $subsecao, array $imagens): void
    {
        foreach ($imagens as $nome => $dados) {
            Storage::disk('local')->put($subsecao->pastaImagens().'/'.$nome, $dados);
        }
    }

    /** Apaga as imagens que já não aparecem no texto. */
    private function limparImagens(Subsecao $subsecao): void
    {
        if (! $subsecao->wasChanged('conteudo')) {
            return;
        }

        $usadas = TextoRico::imagensUsadas($subsecao->conteudo);

        foreach (Storage::disk('local')->files($subsecao->pastaImagens()) as $ficheiro) {
            if (! in_array(basename($ficheiro), $usadas, true)) {
                Storage::disk('local')->delete($ficheiro);
            }
        }
    }

    private function formulario(Subsecao $subsecao)
    {
        try {
            $texto = TextoRico::editar(old('conteudo', $subsecao->conteudo), $subsecao->id);
        } catch (InvalidArgumentException) {
            // O texto devolvido tinha uma imagem inválida: volta sem as imagens novas.
            $texto = TextoRico::editar(preg_replace('/<img\b[^>]*?src="data:[^>]*+>/i', '', old('conteudo')), $subsecao->id);
        }

        return view('subsecoes.form', ['item' => $subsecao, 'subsecoes' => $this->possiveisPais($subsecao), 'texto' => $texto]);
    }

    /** Uma subsecção não pode ficar dentro dela própria nem de uma das suas descendentes. */
    private function possiveisPais(?Subsecao $subsecao)
    {
        return Subsecao::where('departamento_id', auth()->user()->departamento_id)
            ->when($subsecao?->exists, fn ($q) => $q->whereNotIn('id', $subsecao->idsDescendentes()))
            ->orderBy('nome')->pluck('nome', 'id');
    }

    private function validar(Request $request, ?Subsecao $subsecao = null): array
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:160'],
            'subsecao_pai_id' => ['nullable', Rule::in($this->possiveisPais($subsecao)->keys())],
            'conteudo' => self::REGRAS_TEXTO,
            'classificacao' => ['required', Rule::in(self::CLASSIFICACOES)],
            'ordem' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        return ['slug' => Str::slug($dados['nome']), 'ordem' => $dados['ordem'] ?? 0] + $dados + ['subsecao_pai_id' => null];
    }
}
