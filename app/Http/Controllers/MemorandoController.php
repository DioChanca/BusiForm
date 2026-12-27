<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Memorando;
use App\Models\ParticipanteMemorando;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MemorandoController extends Controller
{
    public function index(Request $request) { return $this->search($request); }

    public function search(Request $request)
    {
        $pesquisa = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? '';
        $termo = '%'.addcslashes($pesquisa, '%_\\').'%';

        return view('memorandos.index', [
            'pesquisa' => $pesquisa,
            'items' => Memorando::acessivelA($request->user())->with('autor.departamento')
                ->when($pesquisa !== '', fn ($q) => $q->where(fn ($q) => $q->where('titulo', 'like', $termo)->orWhere('conteudo', 'like', $termo)))
                ->latest('updated_at')->paginate(20)->withQueryString(),
        ]);
    }

    public function create() { return view('memorandos.form', ['item' => new Memorando(['classificacao' => 'privado'])]); }

    public function store(Request $request)
    {
        $memorando = Memorando::create($this->validar($request) + ['autor_id' => $request->user()->id]);

        return redirect()->route('memorandos.show', $memorando)->with('status', 'Memorando criado.');
    }

    public function show(Request $request, Memorando $memorando)
    {
        $this->authorize('view', $memorando);

        $memorando->load('participantes.utilizador.departamento', 'ramos.participante.utilizador.departamento');
        $participante = $memorando->participantes->firstWhere('utilizador_id', $request->user()->id);

        if ($participante && ! $participante->aceite_em) {
            $participante->update(['aceite_em' => now()]);
        }

        return view('memorandos.show', [
            'item' => $memorando,
            'meuRamo' => $participante ? $memorando->ramos->firstWhere('participante_id', $participante->id) : null,
            'pessoas' => Utilizador::opcoes(Utilizador::whereNotIn('id', $memorando->participantes->pluck('utilizador_id')->push($memorando->autor_id))),
            'departamentos' => Departamento::orderBy('nome')->pluck('nome', 'id'),
        ]);
    }

    /** Consultado pela página aberta para saber se há novidades. */
    public function versao(Memorando $memorando)
    {
        $this->authorize('view', $memorando);

        return response()->json(['assinatura' => $memorando->assinatura()]);
    }

    public function edit(Memorando $memorando)
    {
        $this->authorize('update', $memorando);

        return view('memorandos.form', ['item' => $memorando]);
    }

    public function update(Request $request, Memorando $memorando)
    {
        $this->authorize('update', $memorando);
        $memorando->update($this->validar($request) + ['versao' => $memorando->versao + 1]);

        return redirect()->route('memorandos.show', $memorando)->with('status', 'Memorando atualizado.');
    }

    public function destroy(Memorando $memorando)
    {
        $this->authorize('delete', $memorando);
        $memorando->delete();

        return redirect()->route('memorandos.index')->with('status', 'Memorando arquivado.');
    }

    public function invite(Request $request, Memorando $memorando)
    {
        $this->authorize('update', $memorando);

        if ($memorando->classificacao !== 'restrito') {
            return back()->withErrors(['memorando' => 'Um memorando privado é só teu. Muda a classificação para restrito antes de o partilhar.']);
        }

        $dados = $request->validate([
            'utilizador_id' => ['nullable', 'required_without:departamento_id', Rule::exists('utilizadores', 'id')->withoutTrashed()],
            'departamento_id' => ['nullable', Rule::exists('departamentos', 'id')->withoutTrashed()],
        ], ['utilizador_id.required_without' => 'Escolhe uma pessoa ou um departamento.']);

        $convidados = Utilizador::where(fn ($q) => $q->where('id', $dados['utilizador_id'] ?? 0)->orWhere('departamento_id', $dados['departamento_id'] ?? 0))
            ->whereKeyNot($memorando->autor_id)
            ->whereNotIn('id', $memorando->participantes()->pluck('utilizador_id'))->get();

        foreach ($convidados as $convidado) {
            $memorando->participantes()->firstOrCreate(['utilizador_id' => $convidado->id], ['convidado_por' => $request->user()->id]);
        }

        $this->avisar($convidados, $request->user()->nome.' partilhou contigo o memorando "'.$memorando->titulo.'"', 'memorandos.show', $memorando);

        return back()->with('status', $convidados->isEmpty() ? 'Não havia pessoas novas para convidar.' : 'Memorando partilhado com '.$convidados->count().' pessoa(s).');
    }

    public function removeParticipant(Memorando $memorando, ParticipanteMemorando $participante)
    {
        $this->authorize('update', $memorando);
        abort_unless($participante->memorando_id === $memorando->id, 404);

        DB::transaction(function () use ($participante) {
            $participante->ramo()->delete();
            $participante->delete();
        });

        return back()->with('status', 'Participante removido.');
    }

    public function finalize(Memorando $memorando)
    {
        $this->authorize('update', $memorando);
        $memorando->update(['fixado_em' => now()]);

        if ($memorando->classificacao === 'restrito') {
            $this->avisar($memorando->participantes->map->utilizador->reject->trashed(), 'A versão final de "'.$memorando->titulo.'" foi fixada', 'memorandos.show', $memorando);
        }

        return back()->with('status', 'Versão final fixada.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'conteudo' => ['required', 'string', 'max:100000'],
            'classificacao' => ['required', Rule::in(['privado', 'restrito'])],
        ]);
    }
}
