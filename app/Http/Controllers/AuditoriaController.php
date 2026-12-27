<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Documento;
use App\Models\RegistoAuditoria;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        return view('auditoria.index', $this->relatorio($request));
    }

    /** Página preparada para imprimir ou guardar em PDF no navegador. */
    public function exportPdf(Request $request)
    {
        $relatorio = $this->relatorio($request);
        $this->auditar('relatorio.exportado');

        return view('auditoria.relatorio', $relatorio);
    }

    private function relatorio(Request $request): array
    {
        $dados = $request->validate(['de' => ['nullable', 'date_format:Y-m-d'], 'ate' => ['nullable', 'date_format:Y-m-d']]);
        $de = Carbon::parse($dados['de'] ?? now('Europe/Lisbon')->subDays(30)->toDateString(), 'Europe/Lisbon')->startOfDay()->utc();
        $ate = Carbon::parse($dados['ate'] ?? now('Europe/Lisbon')->toDateString(), 'Europe/Lisbon')->endOfDay()->utc();
        $periodo = [$de, $ate];

        $registos = RegistoAuditoria::auditavelPor($request->user())->whereBetween('created_at', $periodo);

        $relatorio = [
            'de' => $de,
            'ate' => $ate,
            'porAcao' => (clone $registos)->selectRaw('acao, count(*) as total')->groupBy('acao')->orderByDesc('total')->pluck('total', 'acao'),
            'porUtilizador' => (clone $registos)->selectRaw('ator_id, count(*) as total')->groupBy('ator_id')->orderByDesc('total')->with('ator.departamento')->limit(20)->get(),
            'tickets' => null,
        ];

        // O gestor audita só os administradores; os dados dos departamentos são do administrador.
        if ($request->user()->perfil === 'administrador') {
            $tickets = Ticket::whereBetween('created_at', $periodo)->get(['id', 'estado', 'prazo_em', 'fechado_em', 'created_at']);
            $documentos = Documento::whereNull('arquivado_em')->selectRaw('departamento_id, count(*) as total')->groupBy('departamento_id')->pluck('total', 'departamento_id');

            $relatorio['tickets'] = [
                'estados' => $tickets->countBy('estado'),
                'foraPrazo' => $tickets->filter(fn (Ticket $t) => in_array($t->situacaoPrazo(), ['atrasado', 'fechado_fora_do_prazo'], true))->count(),
                'horasMedias' => $tickets->whereNotNull('fechado_em')->avg(fn (Ticket $t) => $t->created_at->diffInMinutes($t->fechado_em) / 60),
            ];
            $relatorio['documentos'] = Departamento::withTrashed()->orderBy('nome')->get()
                ->mapWithKeys(fn ($d) => [$d->nome.($d->trashed() ? ' (arquivado)' : '') => $documentos[$d->id] ?? 0]);
        }

        return $relatorio;
    }
}
