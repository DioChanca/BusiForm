@extends('layouts.instalacao', ['passo' => 3])

@section('title', 'Conta de Gestor')

@section('content')
    <h1 class="font-display text-3xl font-extrabold tracking-tight text-slate-950">Criar conta de Gestor</h1>
    <p class="mt-3 text-sm leading-6 text-slate-600">Define os dados da primeira conta de Gestor do BusiForm.</p>

    @if ($errors->any())
        <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            @foreach ($errors->all() as $erro)<p>{{ $erro }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('install.gestor.store') }}" class="mt-5 space-y-4">
        @csrf
        <div>
            <label for="nome" class="mb-2 block text-sm font-semibold">Nome completo</label>
            <input id="nome" name="nome" required value="{{ old('nome') }}" type="text" autocomplete="name" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div>
            <label for="nome_utilizador" class="mb-2 block text-sm font-semibold">Nome de utilizador</label>
            <input id="nome_utilizador" name="nome_utilizador" required value="{{ old('nome_utilizador') }}" type="text" autocomplete="username" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div>
            <label for="email" class="mb-2 block text-sm font-semibold">Email</label>
            <input id="email" name="email" required value="{{ old('email') }}" type="email" autocomplete="email" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold">Palavra-passe</label>
                <input id="password" name="password" required type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold">Confirmar palavra-passe</label>
                <input id="password_confirmation" name="password_confirmation" required type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
            </div>
        </div>
        <p class="text-xs leading-5 text-slate-500">Palavra-passe: mínimo 8 caracteres, com maiúscula, minúscula, número e carácter especial.</p>
        <div class="flex justify-end">
            <button type="submit" class="rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white hover:bg-teal-800">Criar conta</button>
        </div>
    </form>
@endsection
