<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Politica;
use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PoliticaController extends Controller
{
    public function index(Request $request)
    {
        return view('politicas.index', ['items' => Politica::acessivelA($request->user())->with('departamento')->latest()->latest('id')->paginate(20)]);
    }

    public function show(Politica $politica)
    {
        $this->authorize('view', $politica);

        return view('politicas.show', [
            'item' => $politica,
            'pessoas' => Utilizador::opcoes(Utilizador::whereIn('perfil', AutorizacaoController::PERFIS[Politica::class])),
            'departamentos' => Departamento::orderBy('nome')->pluck('nome', 'id'),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Politica::class);

        return view('politicas.form', ['item' => new Politica(['classificacao' => auth()->user()->perfil === 'administrador' ? 'publico' : 'privado'])]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Politica::class);
        $utilizador = $request->user();
        // O âmbito vem de quem escreve, nunca do formulário.
        $departamento = $utilizador->perfil === 'administrador' ? null : $utilizador->departamento_id;

        $dados = $this->validar($request);
        $politica = Politica::create($dados + [
            'departamento_id' => $departamento,
            'autor_id' => $utilizador->id,
            'estado' => 'publicada',
            'publicada_em' => now(),
        ]);
        $this->auditar('politica.criada', $politica, ['titulo' => $politica->titulo]);
        $this->anunciar($politica);

        return redirect()->route('politicas.show', $politica)->with('status', $politica->classificacao === 'restrito' ? 'Política guardada. Escolhe em baixo quem a pode ler.' : 'Política guardada.');
    }

    public function edit(Politica $politica)
    {
        $this->authorize('update', $politica);

        return view('politicas.form', ['item' => $politica]);
    }

    public function update(Request $request, Politica $politica)
    {
        $this->authorize('update', $politica);
        $dados = $this->validar($request);
        $politica->update($dados + [
            'versao' => $politica->versao + 1,
            'estado' => 'publicada',
            'publicada_em' => $politica->publicada_em ?? now(),
        ]);

        // Só as restritas têm lista de acessos.
        if ($politica->classificacao !== 'restrito') {
            $politica->autorizacoes()->delete();
        }

        $this->auditar('politica.alterada', $politica, ['titulo' => $politica->titulo]);
        $this->anunciar($politica);

        return redirect()->route('politicas.show', $politica)->with('status', 'Política atualizada.');
    }

    public function destroy(Politica $politica)
    {
        $this->authorize('update', $politica);
        $politica->delete();
        $this->auditar('politica.arquivada', $politica, ['titulo' => $politica->titulo]);

        return redirect()->route('politicas.index')->with('status', 'Política arquivada.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'conteudo' => ['required', 'string', 'max:100000'],
            'classificacao' => ['required', Rule::in(self::CLASSIFICACOES)],
        ]);
    }

    /** Avisa quem pode ler a política, sempre que é criada ou atualizada. */
    private function anunciar(Politica $politica): void
    {
        $leitores = Utilizador::whereIn('perfil', Politica::LEITORES)->get()->filter(fn ($u) => $u->can('view', $politica));
        $this->avisar($leitores, ($politica->versao > 1 ? 'Política atualizada: ' : 'Nova política: ').$politica->titulo, 'politicas.show', $politica);
    }
}
