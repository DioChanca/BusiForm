<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Politica;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartamentoController extends Controller
{
    public function index()
    {
        return view('departamentos.index', ['departamentos' => Departamento::orderBy('nome')->paginate(20)]);
    }

    public function create()
    {
        return view('departamentos.form', ['departamento' => new Departamento]);
    }

    public function store(Request $request)
    {
        $departamento = Departamento::create($this->validar($request));
        $this->auditar('departamento.criado', $departamento, ['nome' => $departamento->nome]);

        return redirect()->route('departamentos.show', $departamento);
    }

    /** O administrador abre qualquer departamento; as outras pessoas, só o seu. */
    public function show(Request $request, Departamento $departamento)
    {
        $utilizador = $request->user();
        abort_unless($utilizador->perfil === 'administrador' || $utilizador->departamento_id === $departamento->id, 403);

        return view('departamentos.show', [
            'departamento' => $departamento,
            'membros' => $departamento->utilizadores()->orderBy('nome')->get(),
            'politicas' => Politica::acessivelA($utilizador)->doDepartamento($departamento)->orderBy('titulo')->get(),
        ]);
    }

    public function edit(Departamento $departamento)
    {
        return view('departamentos.form', compact('departamento'));
    }

    public function update(Request $request, Departamento $departamento)
    {
        $departamento->update($this->validar($request, $departamento));
        $this->auditar('departamento.alterado', $departamento, ['nome' => $departamento->nome]);

        return redirect()->route('departamentos.show', $departamento);
    }

    public function destroy(Departamento $departamento)
    {
        if ($departamento->administracao) {
            return back()->withErrors(['nome' => 'O departamento dos administradores não pode ser arquivado.']);
        }

        if ($departamento->utilizadores()->exists()) {
            return back()->withErrors(['nome' => 'Muda ou desativa primeiro os utilizadores deste departamento.']);
        }

        $departamento->delete();
        $this->auditar('departamento.arquivado', $departamento, ['nome' => $departamento->nome]);

        return redirect()->route('departamentos.index');
    }

    private function validar(Request $request, ?Departamento $departamento = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:255', Rule::unique('departamentos')->ignore($departamento)->withoutTrashed()],
            'descricao' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
