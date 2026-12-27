@extends('layouts.app')

@section('title', 'Pedidos de suporte')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">Pedidos de suporte</h1>
<div class="mb-4 flex flex-wrap items-center gap-4 text-sm">
<a href="{{ route('tickets.create') }}" class="rounded-xl bg-teal-700 px-4 py-2 font-bold text-white">Novo pedido</a>
@foreach (['' => 'Todos', 'aberto' => 'Abertos', 'pendente' => 'Pendentes', 'fechado' => 'Fechados'] as $estado => $texto)
<a href="{{ route('tickets.index', array_filter(['estado' => $estado])) }}" class="{{ request('estado', '') === $estado ? 'font-bold text-slate-900 underline' : 'font-semibold text-teal-700' }}">{{ $texto }}</a>
@endforeach
</div>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><tr><th class="p-3">Número</th><th class="p-3">Assunto</th><th class="p-3">Destino</th><th class="p-3">Responsável</th><th class="p-3">Estado</th><th class="p-3">Prazo</th></tr>
@forelse ($items as $row)
<tr class="border-t border-slate-100"><td class="p-3"><a class="font-semibold text-teal-700" href="{{ route('tickets.show', $row) }}">{{ $row->numero }}</a></td><td class="p-3">@can('verConversa', $row){{ $row->assunto }}@else<span class="text-slate-400">Só para quem participa</span>@endcan</td><td class="p-3">{{ $row->destinatarios->map->identificacao()->prepend($row->departamentoDestino?->nome)->filter()->join(', ') ?: '—' }}</td><td class="p-3">{{ $row->responsavel?->identificacao() ?? '—' }}</td><td class="p-3">@rotulo($row->estado)</td><td class="p-3">{{ $row->prazo_em?->emLisboa('d/m/Y') ?? '—' }}@if ($row->situacaoPrazo() === 'atrasado') <span class="font-bold text-rose-700">Atrasado</span>@endif</td></tr>
@empty
<tr><td class="p-3 text-slate-500" colspan="6">Não há pedidos para mostrar.</td></tr>
@endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
