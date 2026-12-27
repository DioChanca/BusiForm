<!doctype html>
<html lang="pt-PT" class="h-full bg-[#f4f7f7]">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'Acesso') · {{ $site['nome'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.marca')
</head>
<body class="min-h-full font-sans text-slate-800 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.05fr_.95fr]">
        <section class="relative hidden overflow-hidden bg-[#073268] px-12 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-20">
            <div class="absolute inset-x-0 bottom-0 h-1 bg-brand-orange" aria-hidden="true"></div>
            <div class="absolute -right-36 -top-32 size-[520px] rounded-full border border-white/10"></div><div class="absolute -right-20 -top-16 size-[380px] rounded-full border border-white/10"></div>
            <a href="{{ url('/') }}" class="relative z-10 w-fit rounded-xl bg-white p-2"><img src="{{ $site['logotipo'] ? route('site.marca', ['tipo' => 'logotipo', 'v' => md5($site['logotipo'])]) : asset('logo.png') }}" alt="{{ $site['nome'] }}" class="h-auto w-44"></a>
            <div class="relative z-10 max-w-xl pb-16"><p class="mb-5 text-xs font-bold uppercase tracking-[.2em] text-teal-200">Informação e suporte, num só espaço</p><h1 class="font-display text-4xl font-bold leading-tight xl:text-5xl">O trabalho flui melhor quando a informação está ao alcance.</h1><p class="mt-6 max-w-lg text-base leading-7 text-teal-50/75">Documentos e políticas organizados, pedidos acompanhados e apoio para os equipamentos da empresa.</p><div class="mt-10 flex items-center gap-3 text-sm text-teal-100/80"><span class="grid size-8 place-items-center rounded-full border border-white/20">✓</span> Acesso definido pelo teu perfil e departamento</div></div>
            <p class="relative z-10 text-xs text-teal-100/50">Acesso interno · Português</p>
        </section>
        <section class="flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-10 flex items-center justify-center lg:hidden"><img src="{{ $site['logotipo'] ? route('site.marca', ['tipo' => 'logotipo', 'v' => md5($site['logotipo'])]) : asset('logo.png') }}" alt="{{ $site['nome'] }}" class="h-auto w-44"></a>
                @yield('content')
                <p class="mt-8 text-center text-xs text-slate-400">Acesso destinado a colaboradores autorizados. <a href="{{ route('privacidade') }}" class="underline">Privacidade</a></p>
            </div>
        </section>
    </main>
</body>
</html>
