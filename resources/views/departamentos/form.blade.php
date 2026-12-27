@extends('layouts.app')

@section('title', 'Departamento')

@section('content')
<h1 class="font-display text-2xl font-extrabold text-slate-950">Departamento</h1>
<form method="POST" action="{{ $departamento->exists ? route('departamentos.update', $departamento) : route('departamentos.store') }}" class="max-w-xl space-y-4">
    @csrf
    @if ($departamento->exists) @method('PUT') @endif
    <label class="block text-sm font-semibold">Nome<input type="text" name="nome" value="{{ old('nome', $departamento->nome) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" required></label>
    <label class="block text-sm font-semibold">Apresentação e objetivos<textarea name="descricao" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('descricao', $departamento->descricao) }}</textarea></label>
    <button class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Guardar</button>
</form>
@endsection
