@extends('layouts.app')

@section('title', 'Dispositivo')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">{{ $item->exists ? 'Editar dispositivo' : 'Novo dispositivo' }}</h1>
<form method="POST" action="{{ $item->exists ? route('dispositivos.update', $item) : route('dispositivos.store') }}" class="max-w-xl space-y-4">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <x-campo nome="nome_dispositivo" rotulo="Nome" :valor="$item->nome_dispositivo" required />
    <x-campo nome="identificador" rotulo="Identificador (opcional)" :valor="$item->identificador" />
    <x-campo nome="endereco_ip" rotulo="Endereço IP fixo" :valor="$item->endereco_ip" required />
    <x-escolha nome="equipamento_id" rotulo="Equipamento" :opcoes="$equipamentos" :valor="$item->equipamento_id" vazio="Nenhum" />
    <x-escolha nome="estado" rotulo="Estado" :opcoes="\App\Support\Rotulo::lista(['pendente', 'aprovado', 'bloqueado'])" :valor="$item->estado" />
    <x-botao>Guardar</x-botao>
</form>
@endsection
