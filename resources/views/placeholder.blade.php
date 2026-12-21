@extends('layouts.app')

@section('title', $section ?? 'Em preparação')

@section('content')
<div class="mx-auto max-w-3xl py-10 sm:py-16">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-teal-700 hover:text-teal-900"><span aria-hidden="true">←</span> Voltar à visão geral</a>
    <div class="mt-8 rounded-3xl border border-slate-200 bg-white p-7 shadow-sm sm:p-10">
        <span class="grid size-12 place-items-center rounded-2xl bg-teal-50 text-xl text-teal-700">✳</span>
        <p class="mt-7 text-xs font-bold uppercase tracking-[.16em] text-teal-700">BusiForm · Projeto em desenvolvimento</p>
        <h1 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-slate-950">{{ $section ?? 'Esta área' }}</h1>
        <p class="mt-3 max-w-xl text-sm leading-6 text-slate-500">O espaço visual está preparado. A consulta e gestão de dados desta área serão ligadas ao controlador e às permissões antes de ficar disponível.</p>
        <div class="mt-7 flex flex-wrap gap-3"><a href="{{ url('/') }}" class="rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-teal-800">Ir para a visão geral</a><a href="{{ url('/login') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Iniciar sessão</a></div>
    </div>
</div>
@endsection
