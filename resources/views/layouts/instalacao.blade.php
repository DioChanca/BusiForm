<!doctype html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('layouts.assinatura')
    <link rel="icon" href="{{ asset('icone.ico') }}">
    <title>@yield('title', 'Instalação') · BusiForm</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .instalacao-paineis { display: block; }
        .instalacao-lateral { display: none; }
        .instalacao-passos-movel { display: block; }
        @media (min-width: 640px) {
            .instalacao-paineis {
                display: grid;
                grid-template-columns: minmax(210px, 35%) minmax(0, 1fr);
                align-items: stretch;
            }
            .instalacao-lateral {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }
            .instalacao-passos-movel { display: none; }
        }
    </style>
</head>
<body class="min-h-screen bg-white font-sans text-slate-800 antialiased">
    @php
        $etapas = [1 => 'Boas-vindas', 2 => 'Base de dados', 3 => 'Conta de Gestor', 4 => 'Conclusão'];
    @endphp
    <div class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-6 sm:px-6 sm:py-10">
    <div class="instalacao-paineis w-full max-w-[1080px] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <aside class="instalacao-lateral relative overflow-hidden bg-[#073268] text-white">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_90%_35%,#125ca4_0%,transparent_58%)]" aria-hidden="true"></div>
            <div class="relative px-6 pt-7 lg:px-8 lg:pt-9">
                <div class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded-xl bg-white">
                        <img src="{{ asset('icone.ico') }}" alt="" class="size-7">
                    </span>
                    <div>
                        <p class="font-display text-lg font-extrabold tracking-tight">BusiForm</p>
                        <p class="text-xs text-blue-200">Configuração da plataforma</p>
                    </div>
                </div>
                <div class="mt-8 max-w-sm">
                    <p class="text-xs font-bold uppercase tracking-[.2em] text-[#ff9a37]">Primeira utilização</p>
                    <h2 class="mt-3 font-display text-2xl font-extrabold leading-tight tracking-tight lg:text-3xl">O teu espaço de trabalho começa aqui.</h2>
                    <p class="mt-4 text-sm leading-6 text-blue-100/80">Prepara a plataforma para organizar informação e pedidos da tua empresa.</p>
                </div>
            </div>
            <div class="relative mx-auto w-full max-w-[330px] px-5 py-3" aria-hidden="true">
                <svg viewBox="0 0 380 205" class="w-full" fill="none">
                    <defs>
                        <linearGradient id="painel" x1="52" y1="24" x2="312" y2="177" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#237ed0"/><stop offset="1" stop-color="#0b468b"/>
                        </linearGradient>
                    </defs>
                    <path d="M12 165 368 42M12 188 368 65M12 142 368 19M55 205 368 97" stroke="#77baff" stroke-opacity=".16"/>
                    <rect x="74" y="34" width="237" height="134" rx="14" transform="rotate(-7 74 34)" fill="#052754" fill-opacity=".5"/>
                    <g transform="rotate(-7 72 29)">
                        <rect x="72" y="29" width="237" height="134" rx="14" fill="url(#painel)" stroke="#83c4ff" stroke-opacity=".6"/>
                        <path d="M72 55h237" stroke="#83c4ff" stroke-opacity=".5"/>
                        <circle cx="87" cy="42" r="3" fill="#ff7900"/>
                        <circle cx="98" cy="42" r="3" fill="#83c4ff"/>
                        <circle cx="109" cy="42" r="3" fill="#83c4ff"/>
                        <rect x="87" y="70" width="59" height="75" rx="7" fill="#083d79" fill-opacity=".7"/>
                        <path d="M98 85h34M98 96h26M98 107h30" stroke="#83c4ff" stroke-width="3" stroke-linecap="round"/>
                        <rect x="157" y="70" width="136" height="32" rx="6" fill="#dceeff" fill-opacity=".9"/>
                        <rect x="169" y="81" width="55" height="4" rx="2" fill="#0758a3"/>
                        <rect x="169" y="89" width="85" height="3" rx="1.5" fill="#83c4ff"/>
                        <rect x="157" y="111" width="64" height="34" rx="6" fill="#48a8fa"/>
                        <rect x="229" y="111" width="64" height="34" rx="6" fill="#ff7900"/>
                    </g>
                </svg>
            </div>
            <nav class="relative px-6 pb-7 lg:px-8 lg:pb-9" aria-label="Passos da instalação">
                <div class="mb-3 h-1 w-full max-w-[220px] overflow-hidden rounded-full bg-white/20" aria-hidden="true">
                    <div class="h-full rounded-full bg-[#ff7900]" style="width: {{ $passo * 100 / count($etapas) }}%"></div>
                </div>
                <ol class="flex flex-wrap gap-x-4 gap-y-2">
                    @foreach ($etapas as $numero => $nome)
                        <li class="text-xs {{ $numero > $passo ? 'text-blue-200/60' : 'text-white' }} {{ $numero === $passo ? 'font-bold' : 'font-medium' }}" @if ($numero === $passo) aria-current="step" @endif>
                            {{ $numero }}. {{ $nome }}
                        </li>
                    @endforeach
                </ol>
            </nav>
        </aside>
        <main class="flex min-w-0 flex-col">
            <header class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-8">
                <img src="{{ asset('logo.png') }}" alt="BusiForm" class="h-auto w-32 sm:w-40">
                <span class="rounded-full bg-teal-50 px-3 py-1.5 text-xs font-bold text-teal-800">Configuração inicial</span>
            </header>
            <div class="flex flex-1 items-center justify-center px-5 py-6 sm:px-8 sm:py-8">
                <div class="w-full max-w-lg">
                    <div class="instalacao-passos-movel mb-5">
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-teal-700">Passo {{ $passo }} de {{ count($etapas) }} · {{ $etapas[$passo] }}</p>
                        <div class="mt-2 h-1 w-32 overflow-hidden rounded-full bg-teal-100" aria-hidden="true">
                            <div class="h-full rounded-full bg-[#ff7900]" style="width: {{ $passo * 100 / count($etapas) }}%"></div>
                        </div>
                    </div>
                    @yield('content')
                </div>
            </div>
            <footer class="border-t border-slate-100 px-5 py-3 text-center text-xs text-slate-400 sm:px-8">BusiForm · Assistente de instalação</footer>
        </main>
    </div>
    </div>
</body>
</html>
