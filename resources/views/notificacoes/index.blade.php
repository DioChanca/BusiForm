@extends('layouts.app')

@section('title', 'Notificações')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
<h1 class="font-display text-2xl font-extrabold text-slate-950">Notificações</h1>
<form method="POST" action="{{ route('notificacoes.lidas') }}">@csrf @method('PATCH')<button class="text-sm font-bold text-teal-700">Marcar todas como lidas</button></form>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
@forelse ($items as $row)
<form method="POST" action="{{ route('notificacoes.lida', $row->id) }}" class="border-b border-slate-100 last:border-0">@csrf @method('PATCH')
<button class="flex w-full items-center justify-between gap-4 px-4 py-3 text-left text-sm hover:bg-teal-50"><span class="{{ $row->read_at ? 'text-slate-600' : 'font-bold text-slate-900' }}">@unless ($row->read_at)<span class="mr-1 text-teal-700" aria-label="Por ler">●</span>@endunless {{ $row->data['titulo'] ?? 'Notificação' }}</span><span class="shrink-0 text-xs text-slate-500">{{ $row->created_at->emLisboa() }}</span></button></form>
@empty
<p class="p-4 text-sm text-slate-500">Ainda não tens notificações.</p>
@endforelse
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
