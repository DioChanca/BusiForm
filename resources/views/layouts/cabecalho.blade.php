@php $porLer = auth()->user()?->unreadNotifications()->count() ?? 0; @endphp
<header class="sticky top-0 z-10 flex min-h-[68px] items-center justify-between gap-4 border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur sm:px-8">
    <div class="flex items-center gap-3 lg:hidden">
        <img src="{{ $site['logotipo'] ? route('site.marca', ['tipo' => 'logotipo', 'v' => md5($site['logotipo'])]) : asset('logo.png') }}" alt="{{ $site['nome'] }}" class="h-auto max-h-12 w-28 object-contain object-left">
    </div>
    <div class="hidden min-w-0 flex-1 py-2 lg:block">@auth @include('layouts.departamentos') @endauth</div>
    <div class="flex shrink-0 items-center gap-3">
        <a href="{{ url('/notificacoes') }}" aria-label="Notificações{{ $porLer ? ' ('.$porLer.' por ler)' : '' }}" class="relative grid size-10 place-items-center rounded-xl text-slate-500 hover:bg-slate-100">
            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
            @if ($porLer)<span class="absolute right-1 top-1 grid min-w-4 place-items-center rounded-full bg-teal-600 px-1 text-[10px] font-bold text-white ring-2 ring-white">{{ $porLer > 99 ? '99+' : $porLer }}</span>@endif
        </a>
        <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>
        @auth
        <a href="{{ route('perfil.show') }}" aria-label="O meu perfil" class="flex items-center gap-2.5 rounded-xl p-1 hover:bg-slate-50">
            @if (auth()->user()->foto_path)
                <img src="{{ route('perfil.foto', ['v' => md5(auth()->user()->foto_path)]) }}" alt="" class="size-9 rounded-full object-cover">
            @else
                <span class="grid size-9 place-items-center rounded-full bg-teal-100 text-xs font-bold text-teal-800">{{ mb_strtoupper(mb_substr(auth()->user()->nome, 0, 2)) }}</span>
            @endif
            <span class="hidden sm:block"><span class="block text-sm font-semibold text-slate-800">{{ auth()->user()->nome }}</span><span class="block text-[11px] text-slate-500">@rotulo(auth()->user()->perfil)</span></span>
        </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Sair</button>
            </form>
        @endauth
    </div>
</header>
