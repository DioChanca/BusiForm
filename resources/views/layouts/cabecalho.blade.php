<header class="sticky top-0 z-10 flex h-[68px] items-center justify-between border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur sm:px-8">
    <div class="flex items-center gap-3 lg:hidden">
        <span class="grid size-9 place-items-center rounded-xl bg-teal-700 text-xs font-extrabold text-white">BF</span>
        <span class="font-display font-extrabold text-slate-900">BusiForm</span>
    </div>
    <div class="hidden text-sm text-slate-500 lg:block">{{ $breadcrumb ?? 'Espaço de trabalho' }}</div>
    <div class="flex items-center gap-3">
        <a href="{{ url('/notificacoes') }}" aria-label="Notificações" class="relative grid size-10 place-items-center rounded-xl text-slate-500 hover:bg-slate-100">
            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
            <span class="absolute right-2 top-2 size-2 rounded-full bg-teal-600 ring-2 ring-white"></span>
        </a>
        <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>
        <div class="flex items-center gap-2.5">
            <span class="grid size-9 place-items-center rounded-full bg-teal-100 text-xs font-bold text-teal-800">{{ $userInitials ?? 'BF' }}</span>
            <div class="hidden sm:block"><p class="text-sm font-semibold text-slate-800">{{ $userName ?? 'Colaborador' }}</p><p class="text-[11px] text-slate-500">{{ $userRole ?? 'Consultor' }}</p></div>
        </div>
    </div>
</header>
