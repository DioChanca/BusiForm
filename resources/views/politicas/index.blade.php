@extends('layouts.app')

@section('title', 'Políticas')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">Políticas</h1>
@can('create', App\Models\Politica::class) <a href="{{ route('politicas.create') }}" class="mb-4 inline-block rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Nova política</a> @endcan
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><tr><th class="p-3">Título</th><th class="p-3">Origem</th><th class="p-3">Classificação</th><th class="p-3">Publicada em</th></tr>
@forelse ($items as $row)
<tr class="border-t border-slate-100"><td class="p-3"><a class="font-semibold text-teal-700" href="{{ route('politicas.show', $row) }}">{{ $row->titulo }}</a></td><td class="p-3">{{ $row->origem() }}</td><td class="p-3">@rotulo($row->classificacao)@if ($row->estado === 'rascunho') (rascunho)@endif</td><td class="p-3">{{ $row->publicada_em?->emLisboa('d/m/Y') ?? '—' }}</td></tr>
@empty
<tr><td class="p-3 text-slate-500" colspan="4">Ainda não há políticas.</td></tr>
@endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
