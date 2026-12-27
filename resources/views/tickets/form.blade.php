@extends('layouts.app')

@section('title', 'Novo pedido')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">Novo pedido</h1>
<form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="max-w-xl space-y-4">
    @csrf
    <x-campo nome="assunto" rotulo="Assunto" maxlength="200" required />
    <x-area nome="descricao" rotulo="Descrição" required />
    <fieldset class="space-y-3 rounded-2xl border border-slate-200 bg-white p-4">
        <legend class="px-1 text-sm font-bold">A quem se destina</legend>
        <p class="text-xs text-slate-500">Escolhe um departamento, uma ou mais pessoas, ou ambos.</p>
        <x-escolha nome="departamento_destino_id" rotulo="Departamento" :opcoes="$departamentos" vazio="Nenhum" />
        <div><p class="text-sm font-semibold">Pessoas</p>
        <div class="mt-1 max-h-44 overflow-y-auto rounded-xl border border-slate-300 p-2 text-sm">
            @forelse ($utilizadores as $id => $nome)<label class="flex items-center gap-2 px-1 py-1"><input type="checkbox" name="destinatarios[]" value="{{ $id }}" @checked(in_array($id, old('destinatarios', [])))> {{ $nome }}</label>
            @empty<p class="text-slate-500">Não há outras pessoas registadas.</p>@endforelse
        </div></div>
    </fieldset>
    @if ($equipamentos->isNotEmpty())
    <fieldset class="rounded-2xl border border-slate-200 bg-white p-4 text-sm">
        <legend class="px-1 font-bold">O meu equipamento (opcional)</legend>
        @foreach ($equipamentos as $equipamento)<label class="flex items-center gap-2 py-1"><input type="checkbox" name="equipamentos[]" value="{{ $equipamento->id }}" @checked(in_array($equipamento->id, old('equipamentos', [])))> {{ $equipamento->designacao() }}</label>@endforeach
    </fieldset>
    @endif
    <x-campo nome="prazo_em" rotulo="Data limite (opcional)" tipo="date" :min="now('Europe/Lisbon')->toDateString()" ajuda="Com data limite, o pedido fica marcado como urgente." />
    <x-campo nome="anexos[]" rotulo="Anexos (opcional)" tipo="file" multiple accept="image/png,image/jpeg,application/pdf" ajuda="Até 5 ficheiros PNG, JPG ou PDF, com 5 MB cada." />
    <x-botao>Enviar</x-botao>
</form>
@endsection
