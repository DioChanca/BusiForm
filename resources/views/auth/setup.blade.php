@extends('layouts.guest')

@section('title', 'Preparar instalação')

@section('content')
<div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-xl shadow-slate-900/[.04] sm:p-9">
    <div class="mb-7"><div class="mb-5 flex items-center gap-2"><span class="size-2 rounded-full bg-teal-600"></span><span class="text-xs font-bold uppercase tracking-[.16em] text-teal-700">Instalação · Passo 1 de 2</span></div><h1 class="font-display text-2xl font-extrabold tracking-tight text-slate-950">Preparar o BusiForm</h1><p class="mt-2 text-sm leading-6 text-slate-500">Liga a plataforma à base de dados da empresa para continuar a configuração.</p></div>
    @if ($errors->any())<div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ url('/install') }}" class="space-y-4">
        @csrf
        <div><label for="install_key" class="mb-2 block text-sm font-semibold text-slate-700">Chave de instalação</label><input id="install_key" name="install_key" type="password" autocomplete="off" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10" placeholder="Chave indicada pelo gestor"></div>
        <div class="grid gap-4 sm:grid-cols-2"><div><label for="db_host" class="mb-2 block text-sm font-semibold text-slate-700">Servidor</label><input id="db_host" name="db_host" value="{{ old('db_host', '127.0.0.1') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10"></div><div><label for="db_port" class="mb-2 block text-sm font-semibold text-slate-700">Porta</label><input id="db_port" name="db_port" type="number" value="{{ old('db_port', 3306) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10"></div></div>
        <div><label for="db_database" class="mb-2 block text-sm font-semibold text-slate-700">Base de dados</label><input id="db_database" name="db_database" value="{{ old('db_database') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10" placeholder="busiform"></div>
        <div><label for="db_username" class="mb-2 block text-sm font-semibold text-slate-700">Utilizador MySQL</label><input id="db_username" name="db_username" value="{{ old('db_username') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10"></div>
        <div><label for="db_password" class="mb-2 block text-sm font-semibold text-slate-700">Palavra-passe MySQL</label><input id="db_password" name="db_password" type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10"></div>
        <button type="button" disabled class="mt-2 flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-teal-700/55 px-4 py-3 text-sm font-bold text-white">Assistente ainda não configurado</button>
    </form>
    <p class="mt-5 text-center text-xs leading-5 text-slate-400">As credenciais são usadas para configurar esta instalação. Garante que a pasta de configuração está protegida no servidor.</p>
</div>
@endsection
