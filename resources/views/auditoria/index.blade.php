@extends('layouts.app')

@section('title', 'Auditoria')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="font-display text-2xl font-extrabold text-slate-950">Auditoria</h1>
    <a href="{{ route('auditoria.registos.index') }}" class="text-sm font-bold text-teal-700">Ver todos os registos →</a>
</div>
<p class="mt-1 text-sm text-slate-500">{{ auth()->user()->perfil === 'gestor' ? 'Ações dos administradores.' : 'Ações dos departamentos.' }}</p>
<form method="GET" class="mt-4 flex flex-wrap items-end gap-3">
    <x-campo nome="de" rotulo="De" tipo="date" :valor="$de->emLisboa('Y-m-d')" />
    <x-campo nome="ate" rotulo="Até" tipo="date" :valor="$ate->emLisboa('Y-m-d')" />
    <x-botao>Aplicar</x-botao>
</form>
@include('auditoria.dados')
<form method="POST" action="{{ route('auditoria.exportar-pdf') }}" target="_blank" class="mt-6">
    @csrf
    <input type="hidden" name="de" value="{{ $de->emLisboa('Y-m-d') }}">
    <input type="hidden" name="ate" value="{{ $ate->emLisboa('Y-m-d') }}">
    <x-botao>Exportar relatório (PDF)</x-botao>
</form>
@endsection
