@extends('layouts.app')

@section('title', 'Departamentos')

@section('content')
    <a href="{{ route('departamentos.create') }}" class="mb-4 inline-block rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Novo departamento</a>
    <h1 class="font-display text-3xl font-extrabold tracking-tight text-slate-950">Departamentos</h1>
    <p class="mt-2 text-sm text-slate-600">Consulta os departamentos registados no BusiForm.</p>
    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        @forelse ($departamentos as $departamento)
            <a href="{{ route('departamentos.show', $departamento) }}" class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4 last:border-0 hover:bg-teal-50">
                <span class="min-w-0">
                    <span class="block font-semibold text-slate-900">{{ $departamento->nome }}</span>
                    @if ($departamento->descricao)
                        <span class="mt-1 block truncate text-sm text-slate-600">{{ $departamento->descricao }}</span>
                    @endif
                </span>
                <span aria-hidden="true" class="text-teal-700">→</span>
            </a>
        @empty
            <p class="px-5 py-8 text-sm text-slate-600">Ainda não existem departamentos registados.</p>
        @endforelse
    </div>
    <div class="mt-5">{{ $departamentos->links() }}</div>
@endsection
