@extends('layouts.app')

@section('title', 'Equipamentos')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">Equipamentos</h1>
<a href="{{ route('equipamentos.create') }}" class="mb-4 inline-block rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Novo equipamento</a>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><tr><th class="p-3">Equipamento</th><th class="p-3">Pessoas</th><th class="p-3">Estado</th><th class="p-3">IP</th></tr>
@forelse ($items as $row)
<tr class="border-t border-slate-100"><td class="p-3"><a class="font-semibold text-teal-700" href="{{ route('equipamentos.show', $row) }}">{{ $row->designacao() }}</a></td><td class="p-3">{{ $row->associados() }}</td><td class="p-3">@rotulo($row->estado)@if ($row->reparacaoAberta)<span class="block text-xs text-slate-500">{{ $row->reparacaoAberta->onde() }}</span>@endif</td><td class="p-3">{{ $row->endereco_ip ?? '—' }}</td></tr>
@empty
<tr><td class="p-3 text-slate-500" colspan="4">Ainda não há registos.</td></tr>
@endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
