@extends('layouts.app')

@section('title', $item->nome)

@section('content')
<p class="text-sm text-slate-500"><a class="font-semibold text-teal-700" href="{{ route('subsecoes.index') }}">Subsecções</a> › {{ $item->departamento?->nome }} @if ($item->pai) › <a class="font-semibold text-teal-700" href="{{ route('subsecoes.show', $item->pai) }}">{{ $item->pai->nome }}</a>@endif</p>
<h1 class="mt-2 break-words font-display text-2xl font-extrabold text-slate-950">{{ $item->nome }}</h1>
<p class="mt-1 text-sm text-slate-500">@rotulo($item->classificacao)</p>
@if ($item->conteudo)<article class="texto-rico mt-4 rounded-2xl border border-slate-200 bg-white p-5 text-sm leading-6">{{ $item->conteudoHtml() }}</article>@endif
@foreach ([['Subsecções', $filhas, 'subsecoes.show', 'nome'], ['Documentos', $documentos, 'documentos.show', 'titulo']] as [$titulo, $lista, $rota, $campo])
@if ($lista->isNotEmpty())
<h2 class="mt-6 font-display text-base font-bold text-slate-900">{{ $titulo }}</h2>
<ul class="mt-2 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white text-sm">
    @foreach ($lista as $linha)<li><a class="block px-4 py-3 font-semibold text-teal-700 hover:bg-teal-50" href="{{ route($rota, $linha) }}">{{ $linha->$campo }}</a></li>@endforeach
</ul>
@endif
@endforeach
@if (! $item->conteudo && $filhas->isEmpty() && $documentos->isEmpty())<p class="mt-4 text-sm text-slate-500">Esta subsecção ainda está vazia.</p>@endif
<div class="mt-5 flex flex-wrap items-center gap-4 text-sm font-bold">
@can('update', $item)
<a href="{{ route('subsecoes.edit', $item) }}" class="rounded-xl bg-teal-700 px-4 py-2 text-white">Editar</a>
@if (auth()->user()->dirige($item->departamento_id))
<a href="{{ route('subsecoes.create', ['pai' => $item->id]) }}" class="text-teal-700">Nova subsecção aqui</a>
<x-remover :acao="route('subsecoes.destroy', $item)" pergunta="Arquivar esta subsecção?">Arquivar</x-remover>
@endif
@endcan
@if (auth()->user()->perfil === 'administrador' || auth()->user()->can('update', $item))
<a href="{{ route('documentos.create', ['subsecao' => $item->id]) }}" class="text-teal-700">Publicar documento aqui</a>
@endif
</div>
<x-autorizacoes :item="$item" :acao="route('subsecoes.autorizacoes.store', $item)" :pessoas="$pessoas" :departamentos="$departamentos" />
@endsection
