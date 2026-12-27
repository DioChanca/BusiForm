@extends('layouts.app')

@section('title', $departamento->nome)

@section('content')
    @if (auth()->user()->perfil === 'administrador') <a href="{{ route('departamentos.index') }}" class="text-sm font-semibold text-teal-700">← Departamentos</a> @endif
    <h1 class="mt-4 font-display text-3xl font-extrabold tracking-tight text-slate-950">{{ $departamento->nome }}</h1>
    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="text-sm font-bold text-slate-700">Apresentação e objetivos</h2>
        <p class="mt-2 whitespace-pre-wrap text-sm leading-6 text-slate-600">{{ $departamento->descricao ?: 'Ainda sem apresentação.' }}</p>
    </section>
    <section class="mt-4 rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-sm font-bold text-slate-700">Políticas do departamento</h2>
            @if (auth()->user()->perfil === 'chefe_departamento') <a href="{{ route('politicas.create') }}" class="text-sm font-bold text-teal-700">Nova política</a> @endif
        </div>
        <ul class="mt-2 divide-y divide-slate-100 text-sm">
            @forelse ($politicas as $politica)
                <li class="flex items-center justify-between gap-4 py-2"><a href="{{ route('politicas.show', $politica) }}" class="min-w-0 break-words font-semibold text-teal-700">{{ $politica->titulo }}</a><span class="shrink-0 text-xs text-slate-500">@rotulo($politica->classificacao) · {{ $politica->estado === 'rascunho' ? 'rascunho' : $politica->updated_at->emLisboa('d/m/Y') }}</span></li>
            @empty
                <li class="py-2 text-slate-500">Ainda não há políticas deste departamento.</li>
            @endforelse
        </ul>
    </section>
    <section class="mt-4 rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="text-sm font-bold text-slate-700">Quem pertence</h2>
        <ul class="mt-2 divide-y divide-slate-100 text-sm">
            @forelse ($membros as $membro)
                <li class="flex items-center justify-between gap-4 py-2"><span class="min-w-0 break-words">{{ $membro->nome }}</span><span class="shrink-0 text-xs text-slate-500">{{ $membro->funcao() }}</span></li>
            @empty
                <li class="py-2 text-slate-500">Ainda sem pessoas.</li>
            @endforelse
        </ul>
    </section>
    @if (auth()->user()->perfil === 'administrador')
    <div class="mt-4 flex gap-4">
        <a href="{{ route('departamentos.edit', $departamento) }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Editar</a>
        @unless ($departamento->administracao)
        <form method="POST" action="{{ route('departamentos.destroy', $departamento) }}">@csrf @method('DELETE')<button class="py-2 text-sm font-bold text-rose-700">Arquivar</button></form>
        @endunless
    </div>
    @endif
@endsection
