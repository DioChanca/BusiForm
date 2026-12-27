<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\Reparacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReparacaoController extends Controller
{
    public function store(Request $request, Equipamento $equipamento)
    {
        $dados = $request->validate(Reparacao::regras());

        DB::transaction(function () use ($request, $equipamento, $dados) {
            $atual = Equipamento::whereKey($equipamento->id)->lockForUpdate()->firstOrFail();
            if ($atual->estado === 'abatido' || $atual->reparacaoAberta()->exists()) {
                throw ValidationException::withMessages(['local' => 'Este equipamento já está em reparação ou foi abatido.']);
            }
            $atual->enviarParaReparacao($dados, $request->user());
        });

        return back()->with('status', 'Equipamento em reparação.');
    }

    /** Termina a reparação em curso e indica como fica o equipamento. */
    public function concluir(Request $request, Equipamento $equipamento)
    {
        DB::transaction(function () use ($request, $equipamento) {
            $atual = Equipamento::whereKey($equipamento->id)->lockForUpdate()->firstOrFail();
            $reparacao = $atual->reparacaoAberta()->first();
            if (! $reparacao) {
                throw ValidationException::withMessages(['concluida_em' => 'Este equipamento não tem nenhuma reparação em curso.']);
            }

            $dados = $request->validate([
                'concluida_em' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$reparacao->enviado_em->toDateString(), 'before_or_equal:'.now('Europe/Lisbon')->toDateString()],
                'resultado' => ['nullable', 'string', 'max:5000'],
                'estado_final' => ['required', Rule::in(array_diff(EquipamentoController::ESTADOS, ['em_reparacao']))],
            ], ['concluida_em.after_or_equal' => 'A data de conclusão não pode ser anterior à data de envio.']);

            $reparacao->update(['concluida_em' => $dados['concluida_em'], 'resultado' => $dados['resultado'] ?? null]);
            $atual->update(['estado' => $dados['estado_final']]);
        });

        return back()->with('status', 'Reparação concluída.');
    }
}
