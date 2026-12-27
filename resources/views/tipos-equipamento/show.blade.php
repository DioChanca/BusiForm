@extends('layouts.app')

@section('title', 'Tipo de equipamento')

@section('content')
<a href="{{ route('tipos-equipamento.index') }}" class="text-sm font-semibold text-teal-700">← Tipos de equipamento</a>
<h1 class="mb-4 mt-2 font-display text-2xl font-extrabold text-slate-950">{{ $item->nome }}</h1>
<dl class="mb-4 rounded-2xl border border-slate-200 bg-white p-5 text-sm">
<x-detalhe rotulo="Associação">@rotulo($item->modo_associacao)</x-detalhe>
<x-detalhe rotulo="Estado">{{ $item->ativo ? 'Ativo' : 'Inativo' }}</x-detalhe>
</dl>
<div class="flex gap-4"><a href="{{ route('tipos-equipamento.edit', $item) }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Editar</a>
<x-remover :acao="route('tipos-equipamento.destroy', $item)" pergunta="Remover este tipo? Se já tiver equipamentos, fica apenas inativo.">Remover</x-remover></div>
@endsection
