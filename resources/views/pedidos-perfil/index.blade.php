@extends('layouts.app')

@section('title', 'Pedidos de perfil')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">Pedidos de alteração de perfil</h1>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><tr><th class="p-3">Pessoa</th><th class="p-3">Estado</th><th class="p-3">Data</th></tr>
@forelse ($items as $row)
<tr class="border-t border-slate-100"><td class="p-3"><a class="font-semibold text-teal-700" href="{{ route('pedidos-perfil.show', $row) }}">{{ $row->utilizador?->identificacao() }}</a></td><td class="p-3">@rotulo($row->estado)</td><td class="p-3">{{ $row->created_at->emLisboa() }}</td></tr>
@empty
<tr><td class="p-3 text-slate-500" colspan="3">Ainda não há pedidos.</td></tr>
@endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
