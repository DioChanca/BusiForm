@extends('layouts.app')

@section('title', 'Diretório da empresa')

@section('content')
    <p class="text-xs font-bold uppercase tracking-[.16em] text-teal-700">Empresa</p>
    <h1 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-slate-950">Diretório da empresa</h1>
    <p class="mt-2 text-sm text-slate-600">Explora a organização por departamentos.</p>

    <form method="GET" action="{{ route('empresa.index') }}" class="mt-6 flex max-w-xl gap-2">
        <label for="pesquisa-empresa" class="sr-only">Pesquisar departamentos</label>
        <input id="pesquisa-empresa" name="q" value="{{ $pesquisa }}" maxlength="100" placeholder="Pesquisar departamentos" class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-teal-600 focus:outline-none">
        <x-botao>Pesquisar</x-botao>
    </form>

    <div class="mt-6 grid gap-4 xl:grid-cols-2">
        @forelse ($departamentos as $departamento)
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-start gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-teal-50 text-lg font-bold text-teal-700" aria-hidden="true">⌘</span>
                    <div class="min-w-0">
                        <h2 class="font-display text-lg font-bold text-slate-950">@if (auth()->user()->perfil === 'administrador' || (auth()->user()->perfil !== 'gestor' && auth()->user()->departamento_id === $departamento->id)) <a href="{{ route('departamentos.show', $departamento) }}" class="hover:text-teal-700">{{ $departamento->nome }} →</a> @else {{ $departamento->nome }} @endif</h2>
                        @if ($departamento->descricao)
                            <p class="mt-1 text-sm leading-6 text-slate-600">{{ $departamento->descricao }}</p>
                        @endif
                    </div>
                </div>
                <div class="mt-4 border-t border-slate-100 pt-4 text-sm">
                    <ul class="space-y-1">
                        @forelse ($departamento->subsecoes as $subsecao)
                            <li><a href="{{ route('subsecoes.show', $subsecao) }}" class="font-semibold text-teal-700 hover:text-teal-900">{{ $subsecao->nome }}</a></li>
                        @empty
                            <li class="text-slate-500">Sem subsecções disponíveis para ti.</li>
                        @endforelse
                    </ul>
                    @if (auth()->user()->dirige($departamento->id)) <a href="{{ route('subsecoes.create') }}" class="mt-3 inline-block font-bold text-teal-700 hover:text-teal-900">Nova subsecção →</a> @endif
                </div>
            </article>
        @empty
            <p class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600">Não foram encontrados departamentos.</p>
        @endforelse
    </div>
    <div class="mt-5">{{ $departamentos->links() }}</div>
@endsection
