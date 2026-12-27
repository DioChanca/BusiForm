<section>
    <h2 class="mt-6 font-display text-base font-bold text-slate-900">Ações registadas</h2>
    <table class="mt-2 w-full max-w-2xl text-left text-sm">
        @forelse ($porAcao as $acao => $total)<tr class="border-t border-slate-200"><td class="py-2">{{ \App\Models\RegistoAuditoria::ACOES[$acao] ?? $acao }}</td><td class="py-2 text-right font-semibold">{{ $total }}</td></tr>
        @empty<tr><td class="py-2 text-slate-500">Sem registos neste período.</td></tr>@endforelse
    </table>
    <h2 class="mt-6 font-display text-base font-bold text-slate-900">Ações por utilizador</h2>
    <table class="mt-2 w-full max-w-2xl text-left text-sm">
        @forelse ($porUtilizador as $linha)<tr class="border-t border-slate-200"><td class="py-2">{{ $linha->ator?->identificacao() }}</td><td class="py-2 text-right font-semibold">{{ $linha->total }}</td></tr>
        @empty<tr><td class="py-2 text-slate-500">Sem registos neste período.</td></tr>@endforelse
    </table>
    @if ($tickets)
    <h2 class="mt-6 font-display text-base font-bold text-slate-900">Pedidos de suporte criados no período</h2>
    <table class="mt-2 w-full max-w-2xl text-left text-sm">
        @foreach (['aberto' => 'Abertos', 'pendente' => 'Pendentes', 'fechado' => 'Fechados'] as $estado => $texto)<tr class="border-t border-slate-200"><td class="py-2">{{ $texto }}</td><td class="py-2 text-right font-semibold">{{ $tickets['estados'][$estado] ?? 0 }}</td></tr>@endforeach
        <tr class="border-t border-slate-200"><td class="py-2">Fora do prazo</td><td class="py-2 text-right font-semibold">{{ $tickets['foraPrazo'] }}</td></tr>
        <tr class="border-t border-slate-200"><td class="py-2">Tempo médio de resolução</td><td class="py-2 text-right font-semibold">{{ $tickets['horasMedias'] === null ? '—' : number_format($tickets['horasMedias'], 1, ',', ' ').' h' }}</td></tr>
    </table>
    <h2 class="mt-6 font-display text-base font-bold text-slate-900">Documentos ativos por departamento</h2>
    <table class="mt-2 w-full max-w-2xl text-left text-sm">
        @foreach ($documentos as $nome => $total)<tr class="border-t border-slate-200"><td class="py-2">{{ $nome }}</td><td class="py-2 text-right font-semibold">{{ $total }}</td></tr>@endforeach
    </table>
    @endif
</section>
