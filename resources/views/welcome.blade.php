@extends('layouts.app')

@section('title', 'Visão geral')

@section('content')
<div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
    <div><p class="text-sm font-medium text-teal-700">{{ now('Europe/Lisbon')->locale('pt_PT')->isoFormat('dddd, D [de] MMMM') }}</p><h1 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-slate-950">{{ $saudacao }}, {{ auth()->user()?->nome ?? 'colaborador' }} <span aria-hidden="true">☀</span></h1><p class="mt-2 text-sm text-slate-500">Aqui tens um resumo do que está a acontecer na empresa.</p></div>
    <a href="{{ url('/tickets/create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-3 text-sm font-bold text-white shadow-sm shadow-teal-900/10 transition hover:bg-teal-800"><span class="text-lg leading-none">＋</span> Abrir pedido de suporte</a>
</div>

<section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Resumo">
    @foreach ([['Pedidos abertos', $openTickets ?? '—', 'Em que participas', '◷'], ['Documentos disponíveis', $documentCount ?? '—', 'Que podes consultar', '▤'], ['Políticas publicadas', $policyCount ?? '—', 'Da empresa e do departamento', '◫'], ['Equipamentos associados', $equipmentCount ?? '—', 'No teu perfil', '▣']] as [$label, $value, $hint, $icon])
        @continue($label === 'Políticas publicadas' && ! in_array(auth()->user()?->perfil, \App\Models\Politica::LEITORES, true))
    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[.02]"><div class="flex items-start justify-between"><p class="text-sm font-medium text-slate-500">{{ $label }}</p><span class="grid size-9 place-items-center rounded-xl bg-teal-50 text-lg text-teal-700">{{ $icon }}</span></div><p class="mt-4 font-display text-3xl font-extrabold tracking-tight text-slate-950">{{ $value }}</p><p class="mt-1 text-xs text-slate-500">{{ $hint }}</p></article>
    @endforeach
</section>

@if (in_array(auth()->user()?->perfil, \App\Models\Politica::LEITORES, true))
<section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-900/[.02]">
    <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-6"><div><h2 class="font-display text-base font-bold text-slate-900">Políticas da empresa</h2><p class="mt-1 text-xs text-slate-500">Regras que se aplicam a todos os colaboradores.</p></div>
        @if (auth()->user()->perfil === 'administrador') <a href="{{ route('politicas.create') }}" class="shrink-0 text-sm font-semibold text-teal-700 hover:text-teal-900">Nova política</a> @endif</div>
    @forelse ($politicas as $politica)
        <a href="{{ route('politicas.show', $politica) }}" class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4 last:border-0 hover:bg-slate-50 sm:px-6"><span class="min-w-0 break-words text-sm font-semibold text-slate-800">{{ $politica->titulo }}@if ($politica->departamento_id) <span class="font-normal text-slate-500">· {{ $politica->origem() }}</span>@endif</span><span class="shrink-0 text-xs text-slate-500">Atualizada a {{ $politica->updated_at->emLisboa('d/m/Y') }}</span></a>
    @empty
        <p class="px-5 py-6 text-sm text-slate-500 sm:px-6">Ainda não há políticas da empresa publicadas.</p>
    @endforelse
</section>
@endif

<div class="mt-8 grid gap-6 xl:grid-cols-[1.4fr_.8fr]">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-900/[.02]">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5 sm:px-6"><div><h2 class="font-display text-base font-bold text-slate-900">Os teus pedidos</h2><p class="mt-1 text-xs text-slate-500">Acompanha as atualizações recentes.</p></div><a href="{{ url('/tickets') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">Ver todos <span aria-hidden="true">→</span></a></div>
        @forelse (($recentTickets ?? []) as $ticket)
            <a href="{{ url('/tickets/'.$ticket->id) }}" class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 last:border-0 hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between sm:px-6"><div class="min-w-0"><p class="truncate text-sm font-semibold text-slate-800">{{ $ticket->assunto }}</p><p class="mt-1 text-xs text-slate-500">{{ $ticket->numero }} <span class="px-1">·</span> Atualizado {{ $ticket->updated_at?->diffForHumans() }}</p></div><span class="w-fit rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800">{{ ucfirst($ticket->estado) }}</span></a>
        @empty
            <div class="px-6 py-12 text-center"><span class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-50 text-xl text-slate-400">◷</span><p class="mt-4 text-sm font-semibold text-slate-700">Ainda não tens pedidos recentes</p><p class="mx-auto mt-1 max-w-xs text-xs leading-5 text-slate-500">Quando abrires um pedido, poderás acompanhar aqui o estado e as respostas da equipa.</p><a href="{{ url('/tickets/create') }}" class="mt-4 inline-flex text-sm font-bold text-teal-700 hover:text-teal-900">Criar um pedido <span class="ml-1">→</span></a></div>
        @endforelse
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[.02] sm:p-6">
        <div class="flex items-start justify-between"><div><h2 class="font-display text-base font-bold text-slate-900">Acesso rápido</h2><p class="mt-1 text-xs text-slate-500">Atalhos para o teu dia.</p></div><span class="grid size-9 place-items-center rounded-xl bg-indigo-50 text-lg text-indigo-600">✳</span></div>
        <div class="mt-5 space-y-2">
            @if (auth()->check()) <a href="{{ url('/documentos') }}" class="group flex items-center gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-teal-200 hover:bg-teal-50/50"><span class="grid size-9 place-items-center rounded-lg bg-slate-100 text-slate-600 group-hover:bg-white group-hover:text-teal-700">▤</span><span class="min-w-0 flex-1"><span class="block text-sm font-semibold text-slate-800">Pesquisar documentos</span><span class="mt-0.5 block text-xs text-slate-500">Encontra ficheiros autorizados</span></span><span class="text-slate-300 group-hover:text-teal-700">→</span></a> @endif
            @if (in_array(auth()->user()?->perfil, ['gestor'], true)) <a href="{{ url('/equipamentos') }}" class="group flex items-center gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-teal-200 hover:bg-teal-50/50"><span class="grid size-9 place-items-center rounded-lg bg-slate-100 text-slate-600 group-hover:bg-white group-hover:text-teal-700">▣</span><span class="min-w-0 flex-1"><span class="block text-sm font-semibold text-slate-800">Equipamentos</span><span class="mt-0.5 block text-xs text-slate-500">Gere o parque informático</span></span><span class="text-slate-300 group-hover:text-teal-700">→</span></a> @endif
            @if (in_array(auth()->user()?->perfil, \App\Models\Politica::LEITORES, true)) <a href="{{ url('/politicas') }}" class="group flex items-center gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-teal-200 hover:bg-teal-50/50"><span class="grid size-9 place-items-center rounded-lg bg-slate-100 text-slate-600 group-hover:bg-white group-hover:text-teal-700">◫</span><span class="min-w-0 flex-1"><span class="block text-sm font-semibold text-slate-800">Políticas</span><span class="mt-0.5 block text-xs text-slate-500">Consulta a informação da empresa</span></span><span class="text-slate-300 group-hover:text-teal-700">→</span></a> @endif
        </div>
        <div class="mt-5 rounded-xl bg-[#eff8f6] p-4"><p class="text-xs font-bold uppercase tracking-wider text-teal-800">Precisas de ajuda?</p><p class="mt-1 text-xs leading-5 text-teal-900/70">A equipa responsável pode acompanhar o teu pedido diretamente na plataforma.</p></div>
    </section>
</div>
@endsection
