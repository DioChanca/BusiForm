<?php

namespace App\Http\Controllers;

use App\Models\Autorizacao;
use App\Models\Documento;
use App\Models\Politica;
use App\Models\Subsecao;
use App\Models\Utilizador;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AutorizacaoController extends Controller
{
    /** Perfis que podem abrir cada tipo de recurso. */
    public const PERFIS = [
        Documento::class => ['chefe_departamento', 'departamento', 'consultor'],
        Subsecao::class => ['chefe_departamento', 'departamento', 'consultor'],
        Politica::class => ['chefe_departamento', 'departamento', 'consultor'],
    ];

    public function documento(Request $request, Documento $documento) { return $this->conceder($request, $documento, $documento->titulo, 'documentos.show'); }
    public function subsecao(Request $request, Subsecao $subsecao) { return $this->conceder($request, $subsecao, $subsecao->nome, 'subsecoes.show'); }
    public function politica(Request $request, Politica $politica) { return $this->conceder($request, $politica, $politica->titulo, 'politicas.show'); }

    public function destroy(Autorizacao $autorizacao)
    {
        $recurso = $autorizacao->autorizavel;
        abort_unless($recurso, 404);
        $this->authorize('autorizar', $recurso);

        $autorizacao->delete();
        $this->auditar('autorizacao.retirada', $recurso, $autorizacao->only('utilizador_id', 'departamento_id', 'funcao'));

        return back()->with('status', 'Autorização retirada.');
    }

    private function conceder(Request $request, Model $recurso, string $nome, string $rota)
    {
        $this->authorize('autorizar', $recurso);

        if ($recurso->classificacao !== 'restrito') {
            return back()->withErrors(['autorizacao' => 'Só os recursos restritos têm autorizações.']);
        }

        $perfis = self::PERFIS[$recurso::class];
        $dados = $request->validate([
            'utilizador_id' => ['nullable', Rule::exists('utilizadores', 'id')->whereIn('perfil', $perfis)->withoutTrashed()],
            'departamento_id' => ['nullable', Rule::exists('departamentos', 'id')->withoutTrashed()],
            'funcao' => ['nullable', Rule::in(array_keys(Utilizador::FUNCOES))],
        ]);
        $pessoa = $dados['utilizador_id'] ?? null;
        $departamento = $dados['departamento_id'] ?? null;
        $funcao = $dados['funcao'] ?? null;

        // Uma pessoa ou um grupo: juntar os dois daria acesso a mais gente do que parece.
        if ($pessoa && ($departamento || $funcao)) {
            return back()->withErrors(['utilizador_id' => 'Escolhe uma pessoa ou um grupo, não os dois ao mesmo tempo.']);
        }

        if (! $pessoa && ! $departamento && ! $funcao) {
            return back()->withErrors(['utilizador_id' => 'Escolhe uma pessoa, um departamento ou uma função.']);
        }

        $autorizacao = $recurso->autorizacoes()->firstOrCreate(
            ['utilizador_id' => $pessoa, 'departamento_id' => $departamento, 'funcao' => $funcao],
            ['concedida_por' => $request->user()->id],
        );

        if (! $autorizacao->wasRecentlyCreated) {
            return back()->with('status', 'Este acesso já existia.');
        }

        $this->auditar('autorizacao.concedida', $recurso, array_filter($autorizacao->only('utilizador_id', 'departamento_id', 'funcao')));
        $this->avisar(
            Utilizador::whereIn('perfil', $funcao ? array_intersect($perfis, Utilizador::FUNCOES[$funcao]) : $perfis)
                ->when($pessoa, fn ($q) => $q->whereKey($pessoa))
                ->when($departamento, fn ($q) => $q->where('departamento_id', $departamento))
                ->get(),
            'Tens acesso a "'.$nome.'"', $rota, $recurso,
        );

        return back()->with('status', 'Autorização concedida.');
    }
}
