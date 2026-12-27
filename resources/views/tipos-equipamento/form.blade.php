@extends('layouts.app')

@section('title', 'Tipo de equipamento')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">{{ $item->exists ? 'Editar tipo de equipamento' : 'Novo tipo de equipamento' }}</h1>
<form method="POST" action="{{ $item->exists ? route('tipos-equipamento.update', $item) : route('tipos-equipamento.store') }}" class="max-w-xl space-y-4">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <x-campo nome="nome" rotulo="Nome" :valor="$item->nome" maxlength="100" required />
    <x-escolha nome="modo_associacao" rotulo="Associação" :opcoes="['pessoa' => 'De uma pessoa (computador, telemóvel...)', 'departamento' => 'De um departamento (impressora, projetor...)']" :valor="$item->modo_associacao" />
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="ativo" value="1" @checked(old('_token') ? old('ativo') : $item->ativo)> Disponível para novos equipamentos</label>
    <x-botao>Guardar</x-botao>
</form>
@endsection
