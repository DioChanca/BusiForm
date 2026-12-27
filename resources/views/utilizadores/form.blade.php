@extends('layouts.app')

@section('title', 'Utilizador')

@section('content')
<h1 class="font-display text-2xl font-extrabold text-slate-950">Utilizador</h1>
<form method="POST" action="{{ $utilizador->exists ? route('utilizadores.update', $utilizador) : route('utilizadores.store') }}" class="max-w-xl space-y-4">
    @csrf
    @if ($utilizador->exists) @method('PUT') @endif
    <label class="block text-sm font-semibold">Nome completo<input type="text" name="nome" value="{{ old('nome', $utilizador->nome) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" required></label>
    <label class="block text-sm font-semibold">Nome de utilizador<input type="text" name="nome_utilizador" value="{{ old('nome_utilizador', $utilizador->nome_utilizador) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" required></label>
    <label class="block text-sm font-semibold">Email<input type="email" name="email" value="{{ old('email', $utilizador->email) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" required></label>
    <label class="block text-sm font-semibold">Telefone<input type="text" name="telefone" value="{{ old('telefone', $utilizador->telefone) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></label>
    <label class="block text-sm font-semibold">Perfil<select name="perfil" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">@foreach ($perfis as $p)<option value="{{ $p }}" @selected(old('perfil', $utilizador->perfil) === $p)>{{ ucfirst(str_replace('_', ' de ', $p)) }}</option>@endforeach</select></label>
    @if (! in_array('administrador', $perfis))
    <label class="block text-sm font-semibold">Departamento<select name="departamento_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" required><option value="">Escolhe</option>@foreach ($departamentos as $d)<option value="{{ $d->id }}" @selected(old('departamento_id', $utilizador->departamento_id) == $d->id)>{{ $d->nome }}</option>@endforeach</select></label>
    @endif
    <button class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Guardar</button>
</form>
@endsection
