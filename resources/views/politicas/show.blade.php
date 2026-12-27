@extends('layouts.app')

@section('title', $item->titulo)

@section('content')
<a href="{{ route('politicas.index') }}" class="text-sm font-semibold text-teal-700">← Políticas</a>
<h1 class="mt-2 break-words font-display text-2xl font-extrabold text-slate-950">{{ $item->titulo }}</h1>
<p class="mt-1 text-sm text-slate-500">{{ $item->origem() }} · @rotulo($item->classificacao)@if ($item->estado === 'rascunho') (rascunho)@endif · versão {{ $item->versao }} · {{ $item->updated_at->emLisboa() }}</p>
<article class="mt-4 whitespace-pre-wrap break-words rounded-2xl border border-slate-200 bg-white p-5 text-sm leading-6">{{ $item->conteudo }}</article>
@can('update', $item)
<div class="mt-4 flex gap-4"><a href="{{ route('politicas.edit', $item) }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Editar</a>
<x-remover :acao="route('politicas.destroy', $item)" pergunta="Arquivar esta política?">Arquivar</x-remover></div>
@endcan
<x-autorizacoes :item="$item" :acao="route('politicas.autorizacoes.store', $item)" :pessoas="$pessoas" :departamentos="$departamentos" />
@endsection
