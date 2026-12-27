@extends('layouts.app')

@section('title', 'Memorandos')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">Memorandos</h1>
<div class="mb-4 flex flex-wrap items-end justify-between gap-3">
<form method="GET" action="{{ route('memorandos.search') }}" class="flex items-end gap-2"><x-campo nome="q" rotulo="Pesquisar no título ou no texto" :valor="$pesquisa" maxlength="100" /><x-botao>Pesquisar</x-botao></form>
<a href="{{ route('memorandos.create') }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Novo memorando</a>
</div>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><tr><th class="p-3">Título</th><th class="p-3">Autor</th><th class="p-3">Classificação</th><th class="p-3">Estado</th><th class="p-3">Atualizado</th></tr>
@forelse ($items as $row)
<tr class="border-t border-slate-100"><td class="p-3"><a class="font-semibold text-teal-700" href="{{ route('memorandos.show', $row) }}">{{ $row->titulo }}</a></td><td class="p-3">{{ $row->autor?->identificacao() }}</td><td class="p-3">@rotulo($row->classificacao)</td><td class="p-3">{{ $row->fixado_em ? 'Versão final' : 'Em curso' }}</td><td class="p-3">{{ $row->updated_at->emLisboa() }}</td></tr>
@empty
<tr><td class="p-3 text-slate-500" colspan="5">{{ $pesquisa !== '' ? 'Nada encontrado.' : 'Ainda não há memorandos.' }}</td></tr>
@endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
