@php
    $perfil = auth()->user()?->perfil;
    $todos = ['gestor', 'administrador', 'chefe_departamento', 'departamento', 'consultor'];
    // Entradas que juntam várias páginas, apresentadas como separadores.
    $grupos = [
        'Departamentos' => [
            ['/departamentos/'.auth()->user()?->departamento_id, 'O meu departamento', auth()->user()?->departamento_id ? ['chefe_departamento', 'departamento', 'consultor'] : []],
            ['/empresa', 'Diretório da empresa', ['gestor', 'administrador', 'chefe_departamento', 'consultor']],
            ['/subsecoes', 'Subsecções', $todos],
            ['/departamentos', 'Gerir departamentos', ['administrador']],
        ],
        'Utilizadores' => [
            ['/utilizadores', 'Utilizadores', ['gestor', 'administrador']],
            ['/pedidos-perfil', 'Pedidos de perfil', ['gestor', 'administrador']],
        ],
        'Parque informático' => [
            ['/equipamentos', 'Equipamentos', ['gestor']],
            ['/tipos-equipamento', 'Tipos de equipamento', ['gestor']],
            ['/dispositivos', 'Dispositivos', ['gestor']],
        ],
    ];
    $grupos = array_map(fn ($paginas) => array_values(array_filter($paginas, fn ($p) => in_array($perfil, $p[2], true))), $grupos);
    $menus = [
        'Espaço de trabalho' => [
            ['/', '⌂', 'Visão geral', $todos],
            ['/pesquisa', '⌕', 'Pesquisa', $todos],
            ['Departamentos', '⌘', 'Departamentos', $todos],
            ['/documentos', '▤', 'Documentos', $todos],
            ['/politicas', '◫', 'Políticas', \App\Models\Politica::LEITORES],
            ['/memorandos', '✎', 'Memorandos', $todos],
            ['/tickets', '◷', 'Pedidos de suporte', $todos],
        ],
        'Gestão' => [
            ['Parque informático', '▣', 'Parque informático', ['gestor']],
            ['Utilizadores', '☺', 'Utilizadores', ['gestor', 'administrador']],
            ['/auditoria', '◉', 'Auditoria', ['gestor', 'administrador']],
            ['/copias-seguranca', '⛁', 'Cópias de segurança', ['gestor']],
            ['/configuracao', '✳', 'Configuração', ['gestor']],
        ],
    ];
    $menus = array_filter(array_map(fn ($itens) => array_filter($itens, fn ($i) => in_array($perfil, $i[3], true)), $menus));
    $dentroDe = fn ($url) => $url === '/' ? request()->is('/') : request()->is(ltrim($url, '/'), ltrim($url, '/').'/*');
    $grupoAtual = collect($grupos)->search(fn ($paginas) => collect($paginas)->contains(fn ($p) => $dentroDe($p[0])));
    // Um grupo abre na primeira página a que a pessoa tem acesso.
    $destino = fn ($entrada) => isset($grupos[$entrada]) ? $grupos[$entrada][0][0] : $entrada;
    $ativo = fn ($entrada) => isset($grupos[$entrada]) ? $entrada === $grupoAtual : $dentroDe($entrada);
@endphp
<!doctype html>
<html lang="pt-PT" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title', $site['nome']) · {{ $site['nome'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.marca')
</head>
<body class="min-h-full font-sans text-slate-800 antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[248px_minmax(0,1fr)]">
        <aside class="hidden border-r border-slate-200 bg-white lg:flex lg:flex-col">
            <a href="{{ url('/') }}" class="flex h-[76px] items-center border-b border-slate-100 px-6">
                <img src="{{ $site['logotipo'] ? route('site.marca', ['tipo' => 'logotipo', 'v' => md5($site['logotipo'])]) : asset('logo.png') }}" alt="{{ $site['nome'] }}" class="h-auto max-h-14 w-40 object-contain object-left">
            </a>
            <div class="px-4 pb-6 pt-7">
                @foreach ($menus as $titulo => $itens)
                <p class="{{ $loop->first ? '' : 'mt-8' }} px-3 text-[11px] font-bold uppercase tracking-[.16em] text-slate-400">{{ $titulo }}</p>
                <nav class="mt-3 space-y-1" aria-label="{{ $titulo }}">
                    @foreach ($itens as [$url, $icone, $texto])
                    <a href="{{ url($destino($url)) }}" @if ($ativo($url)) aria-current="page" @endif class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm {{ $ativo($url) ? 'bg-teal-50 font-semibold text-teal-800' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"><span class="w-4 text-center text-base" aria-hidden="true">{{ $icone }}</span> {{ $texto }}</a>
                    @endforeach
                </nav>
                @endforeach
            </div>
        </aside>

        <div class="min-w-0">
            @include('layouts.cabecalho')
            <nav class="flex gap-1 overflow-x-auto border-b border-slate-200 bg-white px-4 py-2 lg:hidden" aria-label="Navegação rápida">
                @foreach (array_merge(...array_values($menus ?: [[]])) as [$url, $icone, $texto])
                <a href="{{ url($destino($url)) }}" @if ($ativo($url)) aria-current="page" @endif class="shrink-0 rounded-lg px-3 py-2 text-xs {{ $ativo($url) ? 'bg-teal-50 font-bold text-teal-800' : 'font-semibold text-slate-600 hover:bg-slate-50' }}">{{ $texto }}</a>
                @endforeach
            </nav>
            @auth @include('layouts.departamentos-movel') @endauth

            <main class="mx-auto w-full max-w-[1440px] px-4 py-7 sm:px-8 sm:py-9">
                @if (session('status'))
                    <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><p class="font-semibold">Não foi possível concluir o pedido.</p><ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif
                @if ($grupoAtual && count($grupos[$grupoAtual]) > 1)
                <nav class="mb-6 flex flex-wrap gap-x-1 border-b border-slate-200" aria-label="{{ $grupoAtual }}" data-separadores>
                    @foreach ($grupos[$grupoAtual] as [$url, $texto])
                    <a href="{{ url($url) }}" @if ($dentroDe($url)) aria-current="page" @endif class="-mb-px shrink-0 border-b-2 px-4 py-2.5 text-sm {{ $dentroDe($url) ? 'border-teal-700 font-bold text-teal-800' : 'border-transparent font-semibold text-slate-500 hover:text-slate-900' }}">{{ $texto }}</a>
                    @endforeach
                </nav>
                @endif
                @yield('content')
            </main>
            <footer class="border-t border-slate-200/80 px-4 py-5 text-center text-xs text-slate-400 sm:px-8">{{ $site['nome'] }} <span class="px-1">·</span> Plataforma interna da empresa <span class="px-1">·</span> <a href="{{ route('privacidade') }}" class="hover:text-teal-700">Privacidade</a></footer>
        </div>
    </div>
</body>
</html>
