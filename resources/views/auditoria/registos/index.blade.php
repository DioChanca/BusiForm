@extends('layouts.app')

@section('title', 'Registos de auditoria')

@section('content')
<a href="{{ route('auditoria.index') }}" class="text-sm font-semibold text-teal-700">← Auditoria</a>
<h1 class="mb-4 mt-2 font-display text-2xl font-extrabold text-slate-950">Registos de auditoria</h1>
<form method="GET" class="mb-4 flex max-w-md items-end gap-2"><x-escolha nome="acao" rotulo="Ação" :opcoes="\App\Models\RegistoAuditoria::ACOES" :valor="request('acao')" vazio="Todas" /><x-botao>Filtrar</x-botao></form>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><tr><th class="p-3">Ação</th><th class="p-3">Quem</th><th class="p-3">IP</th><th class="p-3">Data</th></tr>
@forelse ($items as $row)
<tr class="border-t border-slate-100"><td class="p-3"><a class="font-semibold text-teal-700" href="{{ route('auditoria.registos.show', $row) }}">{{ $row->descricao() }}</a></td><td class="p-3">{{ $row->ator?->identificacao() }}</td><td class="p-3">{{ $row->endereco_ip }}</td><td class="p-3">{{ $row->created_at->emLisboa() }}</td></tr>
@empty
<tr><td class="p-3 text-slate-500" colspan="4">Ainda não há registos.</td></tr>
@endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
