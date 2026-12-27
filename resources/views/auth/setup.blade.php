@extends('layouts.instalacao', ['passo' => 2])

@section('title', 'Configurar base de dados')

@section('content')
    <h1 class="font-display text-3xl font-extrabold tracking-tight text-slate-950">Dados da base de dados</h1>
    <p class="mt-3 text-sm leading-6 text-slate-600">Indica a ligação ao servidor MySQL. Se a base já existir, o assistente executa as migrações em falta.</p>

    @if (isset($errors) && $errors->any())
        <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('install.store') }}" class="mt-6 space-y-4">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="db_host" class="mb-2 block text-sm font-semibold">Servidor</label>
                <input id="db_host" name="db_host" value="{{ old('db_host', config('database.connections.mysql.host', '127.0.0.1')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
            </div>
            <div>
                <label for="db_port" class="mb-2 block text-sm font-semibold">Porta</label>
                <input id="db_port" name="db_port" type="number" min="1" max="65535" value="{{ old('db_port', config('database.connections.mysql.port', 3306)) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
            </div>
        </div>
        <div>
            <label for="db_database" class="mb-2 block text-sm font-semibold">Nome da base de dados</label>
            <input id="db_database" name="db_database" value="{{ old('db_database', 'busiform') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div>
            <label for="db_username" class="mb-2 block text-sm font-semibold">Utilizador MySQL</label>
            <input id="db_username" name="db_username" value="{{ old('db_username', 'root') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div>
            <label for="db_password" class="mb-2 block text-sm font-semibold">Palavra-passe MySQL</label>
            <input id="db_password" name="db_password" type="password" autocomplete="current-password" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-teal-600 focus:outline-none">
            <p class="mt-1 text-xs text-slate-500">Deixa em branco se o utilizador não tiver palavra-passe.</p>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 pt-3">
            <a href="{{ route('install') }}" class="text-sm font-semibold text-slate-600 hover:text-teal-800">Voltar</a>
            <button type="submit" class="rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white hover:bg-teal-800">Instalar BusiForm</button>
        </div>
    </form>
@endsection
