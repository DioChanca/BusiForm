@extends('layouts.app')

@section('title', 'Alterar palavra-passe')

@section('content')
<h1 class="font-display text-2xl font-extrabold text-slate-950">Alterar palavra-passe</h1>
<form method="POST" action="{{ route('password.update') }}" class="max-w-md space-y-4">
    @csrf
    @method('PUT')
    <label class="block text-sm font-semibold">Palavra-passe atual<input type="password" name="atual" value="" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" required></label>
    <label class="block text-sm font-semibold">Nova palavra-passe<input type="password" name="password" value="" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" required></label>
    <label class="block text-sm font-semibold">Confirmar nova palavra-passe<input type="password" name="password_confirmation" value="" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" required></label>
    <button class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Guardar</button>
</form>
@endsection
