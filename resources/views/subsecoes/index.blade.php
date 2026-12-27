@extends('layouts.app')

@section('title', 'Subsecções')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">Subsecções</h1>
@if (auth()->user()->dirige(auth()->user()->departamento_id)) <a href="{{ route('subsecoes.create') }}" class="mb-4 inline-block rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Nova subsecção</a> @endif
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><tr><th class="p-3">Nome</th><th class="p-3">Dentro de</th><th class="p-3">Departamento</th><th class="p-3">Classificação</th></tr>
@forelse ($items as $row)
<tr class="border-t border-slate-100"><td class="p-3"><a class="font-semibold text-teal-700" href="{{ route('subsecoes.show', $row) }}">{{ $row->nome }}</a></td><td class="p-3">{{ $row->pai?->nome ?? '—' }}</td><td class="p-3">{{ $row->departamento?->nome }}</td><td class="p-3">@rotulo($row->classificacao)</td></tr>
@empty
<tr><td class="p-3 text-slate-500" colspan="4">Não há subsecções para mostrar.</td></tr>
@endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
