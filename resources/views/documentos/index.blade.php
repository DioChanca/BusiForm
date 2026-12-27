@extends('layouts.app')

@section('title', 'Documentos')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">{{ $arquivo ? 'Arquivo de documentos' : 'Documentos' }}</h1>
<div class="mb-4 flex flex-wrap items-center gap-4 text-sm font-semibold text-teal-700">
@can('create', App\Models\Documento::class)
<a href="{{ route('documentos.create') }}" class="rounded-xl bg-teal-700 px-4 py-2 font-bold text-white">Publicar documento</a>
@if ($arquivo)<a href="{{ route('documentos.index') }}">Ver documentos ativos</a>@else<a href="{{ route('documentos.index', ['arquivo' => 1]) }}">Ver arquivo</a>@endif
@endcan
<span class="font-normal text-slate-500">Ordenar por: <a class="text-teal-700" href="{{ request()->fullUrlWithQuery(['ordem' => 'data', 'page' => null]) }}">data</a> · <a class="text-teal-700" href="{{ request()->fullUrlWithQuery(['ordem' => 'titulo', 'page' => null]) }}">título</a></span>
</div>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><tr><th class="p-3">Título</th><th class="p-3">Departamento</th><th class="p-3">Classificação</th><th class="p-3">Data</th></tr>
@forelse ($items as $row)
<tr class="border-t border-slate-100"><td class="p-3"><a class="font-semibold text-teal-700" href="{{ route('documentos.show', $row) }}">{{ $row->titulo }}</a></td><td class="p-3">{{ $row->departamento?->nome }}</td><td class="p-3">@rotulo($row->classificacao)</td><td class="p-3">{{ ($arquivo ? $row->arquivado_em : $row->publicado_em)?->emLisboa('d/m/Y') }}</td></tr>
@empty
<tr><td class="p-3 text-slate-500" colspan="4">Não há documentos para mostrar.</td></tr>
@endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
