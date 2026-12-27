@extends('layouts.app')

@section('title', 'Cópias de segurança')

@section('content')
<h1 class="mb-2 font-display text-2xl font-extrabold text-slate-950">Cópias de segurança</h1>
<p class="mb-4 max-w-2xl text-sm text-slate-500">Cada cópia inclui a base de dados, os ficheiros privados e o ficheiro de configuração (.env), e fica na pasta <code>storage/app/copias</code> do servidor. A cópia diária das 02:00 só corre se o servidor executar <code>php artisan schedule:run</code> todos os minutos.</p>
<form method="POST" action="{{ route('copias-seguranca.store') }}" class="mb-5">
    @csrf
    <x-botao>Criar cópia agora</x-botao>
</form>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><tr><th class="p-3">Data</th><th class="p-3">Tipo</th><th class="p-3">Estado</th><th class="p-3">Tamanho</th><th class="p-3">Pasta</th></tr>
@forelse ($items as $row)
<tr class="border-t border-slate-100"><td class="p-3">{{ $row->created_at->emLisboa() }}</td><td class="p-3">@rotulo($row->tipo)</td><td class="p-3">@rotulo($row->estado)@if ($row->mensagem)<span class="block text-xs text-rose-700">{{ $row->mensagem }}</span>@endif</td><td class="p-3">{{ $row->tamanho_bytes ? \Illuminate\Support\Number::fileSize($row->tamanho_bytes, 1) : '—' }}</td><td class="p-3">{{ $row->caminho ?? '—' }}</td></tr>
@empty
<tr><td class="p-3 text-slate-500" colspan="5">Ainda não há cópias.</td></tr>
@endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
