<!doctype html>
<html lang="pt-PT" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'BusiForm') · BusiForm</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans text-slate-800 antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[248px_minmax(0,1fr)]">
        <aside class="hidden border-r border-slate-200 bg-white lg:flex lg:flex-col">
            <a href="{{ url('/') }}" class="flex h-[76px] items-center gap-3 border-b border-slate-100 px-6">
                <span class="grid size-10 place-items-center rounded-xl bg-teal-700 text-sm font-extrabold tracking-tight text-white">BF</span>
                <span class="font-display text-lg font-extrabold tracking-tight text-slate-900">BusiForm</span>
            </a>
            <div class="px-4 pt-7">
                <p class="px-3 text-[11px] font-bold uppercase tracking-[.16em] text-slate-400">Espaço de trabalho</p>
                <nav class="mt-3 space-y-1" aria-label="Navegação principal">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 rounded-xl bg-teal-50 px-3 py-2.5 text-sm font-semibold text-teal-800"><span class="text-base">⌂</span> Visão geral</a>
                    <a href="{{ url('/documentos') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900"><span class="text-base">▤</span> Documentos</a>
                    <a href="{{ url('/politicas') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900"><span class="text-base">◫</span> Políticas</a>
                    <a href="{{ url('/tickets') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900"><span class="text-base">◷</span> Pedidos de suporte</a>
                    <a href="{{ url('/memorandos') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900"><span class="text-base">▧</span> Memorandos</a>
                </nav>
                <p class="mt-8 px-3 text-[11px] font-bold uppercase tracking-[.16em] text-slate-400">Empresa</p>
                <nav class="mt-3 space-y-1" aria-label="Gestão da empresa">
                    <a href="{{ url('/equipamentos') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900"><span class="text-base">▣</span> Equipamentos</a>
                    <a href="{{ url('/departamentos') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900"><span class="text-base">⌘</span> Departamentos</a>
                    <a href="{{ url('/auditoria') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900"><span class="text-base">◉</span> Auditoria</a>
                </nav>
            </div>
            <div class="mt-auto p-4">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-700"><span class="size-2 rounded-full bg-amber-400"></span> Projeto em desenvolvimento</div>
                    <p class="mt-2 text-xs leading-5 text-slate-500">Algumas áreas ainda estão a ser preparadas.</p>
                </div>
            </div>
        </aside>

        <div class="min-w-0">
            @include('layouts.cabecalho')
            <nav class="flex gap-1 overflow-x-auto border-b border-slate-200 bg-white px-4 py-2 lg:hidden" aria-label="Navegação rápida">
                <a href="{{ url('/') }}" class="shrink-0 rounded-lg bg-teal-50 px-3 py-2 text-xs font-bold text-teal-800">Resumo</a>
                <a href="{{ url('/documentos') }}" class="shrink-0 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Documentos</a>
                <a href="{{ url('/tickets') }}" class="shrink-0 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Suporte</a>
                <a href="{{ url('/memorandos') }}" class="shrink-0 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Memorandos</a>
                <a href="{{ url('/equipamentos') }}" class="shrink-0 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Equipamentos</a>
            </nav>

            <main class="mx-auto w-full max-w-[1440px] px-4 py-7 sm:px-8 sm:py-9">
                @if (session('status'))
                    <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><p class="font-semibold">Não foi possível concluir o pedido.</p><ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif
                @yield('content')
            </main>
            <footer class="border-t border-slate-200/80 px-4 py-5 text-center text-xs text-slate-400 sm:px-8">BusiForm <span class="px-1">·</span> Plataforma interna da empresa</footer>
        </div>
    </div>
</body>
</html>
