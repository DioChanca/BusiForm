<!doctype html>
<html lang="pt-PT" class="h-full bg-[#f4f7f7]">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'Acesso') · BusiForm</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans text-slate-800 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.05fr_.95fr]">
        <section class="relative hidden overflow-hidden bg-[#123b3b] px-12 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-20">
            <div class="absolute -right-36 -top-32 size-[520px] rounded-full border border-white/10"></div><div class="absolute -right-20 -top-16 size-[380px] rounded-full border border-white/10"></div>
            <a href="{{ url('/') }}" class="relative z-10 flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-white text-sm font-extrabold text-teal-900">BF</span><span class="font-display text-lg font-extrabold">BusiForm</span></a>
            <div class="relative z-10 max-w-xl pb-16"><p class="mb-5 text-xs font-bold uppercase tracking-[.2em] text-teal-200">Informação e suporte, num só espaço</p><h1 class="font-display text-4xl font-bold leading-tight xl:text-5xl">O trabalho flui melhor quando a informação está ao alcance.</h1><p class="mt-6 max-w-lg text-base leading-7 text-teal-50/75">Documentos organizados, pedidos acompanhados e equipamentos ligados ao contexto de cada equipa.</p><div class="mt-10 flex items-center gap-3 text-sm text-teal-100/80"><span class="grid size-8 place-items-center rounded-full border border-white/20">✓</span> Acesso definido pelo teu perfil e departamento</div></div>
            <p class="relative z-10 text-xs text-teal-100/50">Acesso interno · Português</p>
        </section>
        <section class="flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-10 flex items-center justify-center gap-3 lg:hidden"><span class="grid size-10 place-items-center rounded-xl bg-teal-700 text-sm font-extrabold text-white">BF</span><span class="font-display text-lg font-extrabold text-slate-900">BusiForm</span></a>
                @yield('content')
                <p class="mt-8 text-center text-xs text-slate-400">Acesso destinado a colaboradores autorizados.</p>
            </div>
        </section>
    </main>
</body>
</html>
