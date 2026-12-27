<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Documento;
use App\Models\Subsecao;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DocumentoController extends Controller
{
    private const MIMES = 'image/png,image/jpeg,application/pdf,video/mp4,video/webm,audio/mpeg,audio/wav,audio/x-wav,audio/ogg,audio/mp4,audio/x-m4a,application/ogg';
    private const EXTENSOES = 'png,jpg,jpeg,pdf,mp4,webm,mp3,wav,ogg,m4a';
    private const MAXIMO_KB = 1048576;

    public function index(Request $request)
    {
        $dados = $request->validate(['ordem' => ['nullable', Rule::in(['data', 'titulo'])]]);
        $utilizador = $request->user();
        $arquivo = $request->boolean('arquivo') && $utilizador->can('create', Documento::class);

        $consulta = Documento::acessivelA($utilizador)->with('departamento');
        $arquivo ? $consulta->whereNotNull('arquivado_em') : $consulta->whereNull('arquivado_em');
        ($dados['ordem'] ?? null) === 'titulo' ? $consulta->orderBy('titulo') : $consulta->latest('publicado_em')->latest('id');

        return view('documentos.index', ['items' => $consulta->paginate(20)->withQueryString(), 'arquivo' => $arquivo]);
    }

    public function create(Request $request)
    {
        $this->authorize('create', Documento::class);

        return view('documentos.form', [
            'item' => new Documento(['subsecao_id' => $request->integer('subsecao') ?: null]),
            'subsecoes' => $this->subsecoes($request->user()),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Documento::class);
        $dados = $this->validar($request);
        $dados['departamento_id'] = $this->departamento($dados, $request->user()->departamento_id);

        $documento = Documento::create($dados + $this->guardarFicheiro($request->file('ficheiro')) + [
            'autor_id' => $request->user()->id,
            'publicado_em' => now(),
        ]);
        $this->auditar('documento.publicado', $documento, ['titulo' => $documento->titulo]);

        return redirect()->route('documentos.show', $documento)->with('status', 'Documento publicado.');
    }

    public function show(Documento $documento)
    {
        $this->authorize('view', $documento);

        return view('documentos.show', [
            'item' => $documento,
            'pessoas' => Utilizador::opcoes(Utilizador::whereIn('perfil', AutorizacaoController::PERFIS[Documento::class])),
            'departamentos' => Departamento::orderBy('nome')->pluck('nome', 'id'),
        ]);
    }

    /** Entrega o ficheiro só para visualização; aceita pedidos parciais para vídeo e áudio. */
    public function ficheiro(Request $request, Documento $documento)
    {
        $this->authorize('view', $documento);
        abort_unless(Storage::disk($documento->disco)->exists($documento->caminho), 404);

        // Um vídeo gera muitos pedidos parciais: regista-se apenas o primeiro.
        if ($documento->classificacao === 'restrito' && Str::startsWith($request->header('Range', 'bytes=0-'), 'bytes=0-')) {
            $this->auditar('documento.consultado', $documento, ['titulo' => $documento->titulo]);
        }

        return response()->file(Storage::disk($documento->disco)->path($documento->caminho), [
            'Content-Type' => $documento->mime_type,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function edit(Request $request, Documento $documento)
    {
        $this->authorize('update', $documento);

        return view('documentos.form', ['item' => $documento, 'subsecoes' => $this->subsecoes($request->user())]);
    }

    public function update(Request $request, Documento $documento)
    {
        $this->authorize('update', $documento);
        $dados = $this->validar($request, $documento);
        $dados['departamento_id'] = $this->departamento($dados, $documento->departamento_id);

        if (! $request->hasFile('ficheiro')) {
            $documento->update($dados);
            $this->limparAutorizacoes($documento);
            $this->auditar('documento.alterado', $documento, ['titulo' => $documento->titulo]);

            return redirect()->route('documentos.show', $documento)->with('status', 'Documento atualizado.');
        }

        // Um ficheiro novo cria um documento novo; o anterior segue para o arquivo.
        $ficheiro = $this->guardarFicheiro($request->file('ficheiro'));

        $novo = DB::transaction(function () use ($request, $documento, $dados, $ficheiro) {
            $novo = Documento::create($dados + $ficheiro + [
                'autor_id' => $request->user()->id,
                'substitui_documento_id' => $documento->id,
                'publicado_em' => now(),
            ]);

            foreach ($documento->autorizacoes as $autorizacao) {
                $novo->autorizacoes()->create($autorizacao->only('utilizador_id', 'departamento_id', 'funcao', 'concedida_por'));
            }

            $this->limparAutorizacoes($novo);
            $documento->update(['arquivado_em' => now(), 'titulo' => Str::limit($documento->titulo, 197, '').' v_']);
            $this->auditar('documento.substituido', $novo, ['titulo' => $novo->titulo, 'anterior' => $documento->id]);

            return $novo;
        });

        return redirect()->route('documentos.show', $novo)->with('status', 'Documento substituído. A versão anterior está no arquivo.');
    }

    public function destroy(Documento $documento)
    {
        $this->authorize('update', $documento);
        $documento->update(['arquivado_em' => now()]);
        $this->auditar('documento.arquivado', $documento, ['titulo' => $documento->titulo]);

        return redirect()->route('documentos.index')->with('status', 'Documento enviado para o arquivo.');
    }

    private function validar(Request $request, ?Documento $documento = null): array
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:200'],
            'descricao' => ['nullable', 'string', 'max:5000'],
            'classificacao' => ['required', Rule::in(self::CLASSIFICACOES)],
            'subsecao_id' => [
                // O administrador publica em qualquer departamento: é a subsecção que o define.
                ! $documento && $request->user()->perfil === 'administrador' ? 'required' : 'nullable',
                Rule::in($this->subsecoes($request->user())->keys()),
            ],
            'ficheiro' => [$documento ? 'nullable' : 'required', 'file', 'mimetypes:'.self::MIMES, 'extensions:'.self::EXTENSOES, 'max:'.self::MAXIMO_KB],
        ], ['ficheiro.mimetypes' => 'Só são aceites imagens (PNG, JPG), PDF, vídeo (MP4, WebM) e áudio (MP3, WAV, OGG, M4A).']);

        return array_diff_key($dados, ['ficheiro' => true]) + ['subsecao_id' => null];
    }

    private function departamento(array $dados, ?int $predefinido): int
    {
        return $dados['subsecao_id'] ? Subsecao::findOrFail($dados['subsecao_id'])->departamento_id : $predefinido;
    }

    private function subsecoes(Utilizador $utilizador)
    {
        return Subsecao::acessivelA($utilizador)->with('departamento')
            ->when($utilizador->perfil !== 'administrador', fn ($q) => $q->where('departamento_id', $utilizador->departamento_id))
            ->orderBy('nome')->get()
            ->mapWithKeys(fn (Subsecao $s) => [$s->id => $utilizador->perfil === 'administrador' ? $s->departamento?->nome.' › '.$s->nome : $s->nome]);
    }

    private function guardarFicheiro(UploadedFile $ficheiro): array
    {
        return [
            'disco' => 'local',
            'caminho' => $ficheiro->store('documentos', 'local'),
            'nome_original' => Str::limit($ficheiro->getClientOriginalName(), 200, ''),
            'mime_type' => $ficheiro->getMimeType(),
            'tamanho_bytes' => $ficheiro->getSize(),
            'sha256' => hash_file('sha256', $ficheiro->getRealPath()),
        ];
    }

    /** As autorizações mantêm-se até o documento passar a público. */
    private function limparAutorizacoes(Documento $documento): void
    {
        if ($documento->classificacao === 'publico') {
            $documento->autorizacoes()->delete();
        }
    }
}
