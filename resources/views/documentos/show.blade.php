@extends('layouts.app')

@section('title', $item->titulo)

@section('content')
@php $url = route('documentos.ficheiro', $item); @endphp
<a href="{{ route('documentos.index') }}" class="text-sm font-semibold text-teal-700">← Documentos</a>
<h1 class="mt-2 break-words font-display text-2xl font-extrabold text-slate-950">{{ $item->titulo }}</h1>
<p class="mt-1 text-sm text-slate-500">{{ $item->departamento?->nome }}{{ $item->subsecao ? ' › '.$item->subsecao->nome : '' }} · @rotulo($item->classificacao) · {{ $item->autor?->identificacao() }} · {{ $item->publicado_em?->emLisboa() }}</p>
@if ($item->arquivado_em)<p class="mt-3 w-fit rounded-xl bg-amber-50 px-3 py-2 text-sm text-amber-900">Arquivado em {{ $item->arquivado_em->emLisboa() }}. Só para consulta.</p>@endif
@if ($item->descricao)<p class="mt-4 max-w-3xl whitespace-pre-wrap text-sm leading-6 text-slate-700">{{ $item->descricao }}</p>@endif

<div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white" oncontextmenu="return false">
    @if (str_starts_with($item->mime_type, 'image/'))
        <img src="{{ $url }}" alt="{{ $item->titulo }}" draggable="false" class="mx-auto max-h-[80vh] max-w-full">
    @elseif (str_starts_with($item->mime_type, 'video/'))
        <video src="{{ $url }}" controls controlsList="nodownload" preload="metadata" class="max-h-[80vh] w-full bg-black"></video>
    @elseif ($item->mime_type === 'application/pdf')
        <iframe src="{{ $url }}#toolbar=0" title="{{ $item->titulo }}" class="h-[80vh] w-full"></iframe>
    @else
        <audio src="{{ $url }}" controls controlsList="nodownload" preload="metadata" class="w-full p-4"></audio>
    @endif
</div>

@can('update', $item)
<div class="mt-5 flex gap-4"><a href="{{ route('documentos.edit', $item) }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Editar ou substituir</a>
<x-remover :acao="route('documentos.destroy', $item)" pergunta="Enviar este documento para o arquivo?">Arquivar</x-remover></div>
@endcan
<x-autorizacoes :item="$item" :acao="route('documentos.autorizacoes.store', $item)" :pessoas="$pessoas" :departamentos="$departamentos" />
@endsection
