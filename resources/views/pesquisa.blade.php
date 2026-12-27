@extends('layouts.app')

@section('title', 'Pesquisa')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">Pesquisa</h1>
<form method="GET" class="grid max-w-4xl items-end gap-3 sm:grid-cols-[2fr_1fr_1fr_auto]">
    <x-campo nome="q" rotulo="Nome do documento ou da subsecção" :valor="$pesquisa" maxlength="100" required />
    <x-escolha nome="departamento" rotulo="Departamento" :opcoes="$departamentos" :valor="request('departamento')" vazio="Todos" />
    <x-campo nome="desde" rotulo="Desde" tipo="date" :valor="request('desde')" />
    <x-botao>Pesquisar</x-botao>
</form>
@if ($pesquisa !== '')
    @if ($subsecoes->isEmpty() && $documentos->isEmpty())
        <p class="mt-6 text-sm text-slate-500">Não foi encontrado nada a que tenhas acesso.</p>
    @endif
    @foreach ([['Subsecções', $subsecoes, 'subsecoes.show', 'nome'], ['Documentos', $documentos, 'documentos.show', 'titulo']] as [$titulo, $lista, $rota, $campo])
        @if ($lista->isNotEmpty())
        <h2 class="mt-7 font-display text-base font-bold text-slate-900">{{ $titulo }}</h2>
        <ul class="mt-2 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white text-sm">
            @foreach ($lista as $resultado)
            <li><a href="{{ route($rota, $resultado) }}" class="flex justify-between gap-4 px-4 py-3 hover:bg-teal-50"><span class="font-semibold text-teal-700">{{ $resultado->$campo }}</span><span class="text-slate-500">{{ $resultado->departamento?->nome }} · {{ $resultado->created_at->emLisboa('d/m/Y') }}</span></a></li>
            @endforeach
        </ul>
        @endif
    @endforeach
@endif
@endsection
