@extends('layouts.guest')

@section('title', 'Iniciar sessão')

@section('content')
<div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-xl shadow-slate-900/[.04] sm:p-9">
    <div class="mb-8"><p class="text-xs font-bold uppercase tracking-[.16em] text-teal-700">Bem-vindo de volta</p><h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-slate-950">Iniciar sessão</h1><p class="mt-2 text-sm leading-6 text-slate-500">Usa as credenciais da tua conta empresarial.</p></div>
    @if ($errors->any())<div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ url('/login') }}" class="space-y-5">
        @csrf
        <div><label for="identificador" class="mb-2 block text-sm font-semibold text-slate-700">Email ou nome de utilizador</label><input id="identificador" name="identificador" type="text" autocomplete="username" value="{{ old('identificador') }}" required autofocus class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10" placeholder="nome@empresa.pt">@error('identificador')<p class="mt-2 text-xs text-rose-700">{{ $message }}</p>@enderror</div>
        <div><div class="mb-2 flex items-center justify-between"><label for="password" class="text-sm font-semibold text-slate-700">Palavra-passe</label><a href="{{ url('/recuperar-acesso') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900">Esqueceste-te?</a></div><input id="password" name="password" type="password" autocomplete="current-password" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10" placeholder="Introduz a tua palavra-passe">@error('password')<p class="mt-2 text-xs text-rose-700">{{ $message }}</p>@enderror</div>
        <label class="flex items-center gap-2.5 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600"> Manter sessão iniciada neste dispositivo</label>
        <button type="button" disabled class="mt-2 flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-teal-700/55 px-4 py-3 text-sm font-bold text-white">Acesso ainda não configurado</button>
    </form>
    <div class="mt-6 flex items-start gap-3 rounded-xl bg-slate-50 p-3.5"><span class="mt-0.5 text-teal-700">ⓘ</span><p class="text-xs leading-5 text-slate-500">O acesso requer um dispositivo registado e pode pedir uma segunda confirmação de identidade. O fluxo de autenticação ainda está a ser implementado.</p></div>
</div>
@endsection
