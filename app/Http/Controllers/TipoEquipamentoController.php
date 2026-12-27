<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\TipoEquipamento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipoEquipamentoController extends Controller
{
    public function index() { return view('tipos-equipamento.index', ['items' => TipoEquipamento::withCount('equipamentos')->orderBy('nome')->paginate(20)]); }
    public function create() { return view('tipos-equipamento.form', ['item' => new TipoEquipamento(['modo_associacao' => 'pessoa', 'ativo' => true])]); }

    public function store(Request $request)
    {
        TipoEquipamento::create($this->validar($request));

        return redirect()->route('tipos-equipamento.index')->with('status', 'Tipo de equipamento criado.');
    }

    public function show(TipoEquipamento $tipoEquipamento) { return view('tipos-equipamento.show', ['item' => $tipoEquipamento]); }
    public function edit(TipoEquipamento $tipoEquipamento) { return view('tipos-equipamento.form', ['item' => $tipoEquipamento]); }

    public function update(Request $request, TipoEquipamento $tipoEquipamento)
    {
        $dados = $this->validar($request, $tipoEquipamento);

        if ($dados['modo_associacao'] === 'pessoa' && $tipoEquipamento->equipamentos()->where(fn ($q) => $q->where('todo_departamento', true)->orHas('utilizadoresAtivos', '>', 1))->exists()) {
            return back()->withInput()->withErrors(['modo_associacao' => 'Há equipamentos deste tipo com mais de uma pessoa associada.']);
        }

        $tipoEquipamento->update($dados);

        return redirect()->route('tipos-equipamento.show', $tipoEquipamento)->with('status', 'Tipo de equipamento atualizado.');
    }

    /** Um tipo já usado fica inativo; só se apaga um tipo sem equipamentos. */
    public function destroy(TipoEquipamento $tipoEquipamento)
    {
        if (Equipamento::withTrashed()->where('tipo_equipamento_id', $tipoEquipamento->id)->exists()) {
            $tipoEquipamento->update(['ativo' => false]);

            return redirect()->route('tipos-equipamento.index')->with('status', 'O tipo tem equipamentos registados, por isso ficou inativo.');
        }

        $tipoEquipamento->delete();

        return redirect()->route('tipos-equipamento.index')->with('status', 'Tipo de equipamento removido.');
    }

    private function validar(Request $request, ?TipoEquipamento $tipo = null): array
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100', Rule::unique('tipos_equipamento')->ignore($tipo)],
            'modo_associacao' => ['required', Rule::in(['pessoa', 'departamento'])],
        ]);

        return $dados + ['ativo' => $request->boolean('ativo')];
    }
}
