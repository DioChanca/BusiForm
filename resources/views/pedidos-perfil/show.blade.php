@extends('layouts.app')

@section('title', 'Pedido de perfil')

@section('content')
<a href="{{ route('pedidos-perfil.index') }}" class="text-sm font-semibold text-teal-700">← Pedidos de perfil</a>
<h1 class="mb-4 mt-2 font-display text-2xl font-extrabold text-slate-950">Pedido de {{ $item->utilizador?->identificacao() }}</h1>
<dl class="mb-4 rounded-2xl border border-slate-200 bg-white p-5 text-sm">
@foreach (['nome' => 'Nome', 'email' => 'Email', 'telefone' => 'Telefone'] as $campo => $rotulo)
@if (array_key_exists($campo, $item->valores_propostos))<x-detalhe :rotulo="$rotulo">{{ $item->estado === 'pendente' ? ($item->utilizador?->$campo ?: '(vazio)').' → ' : '' }}{{ $item->valores_propostos[$campo] ?: '(vazio)' }}</x-detalhe>@endif
@endforeach
@if (isset($item->valores_propostos['foto_path']))<x-detalhe rotulo="Foto">@if ($item->estado === 'recusado')Foto recusada @else<img src="{{ route('pedidos-perfil.foto', $item) }}" alt="Foto pedida" class="mt-1 size-28 rounded-full object-cover">@endif</x-detalhe>@endif
<x-detalhe rotulo="Estado">@rotulo($item->estado){{ $item->aprovador ? ' por '.$item->aprovador->identificacao().' em '.$item->decidido_em?->emLisboa() : '' }}</x-detalhe>
@if ($item->observacao)<x-detalhe rotulo="Observação">{{ $item->observacao }}</x-detalhe>@endif
</dl>
@can('decidir', $item)
<form method="POST" action="{{ route('pedidos-perfil.decide', $item) }}" class="max-w-xl space-y-4">
    @csrf
    @method('PATCH')
    <x-area nome="observacao" rotulo="Observação (obrigatória se recusares)" linhas="3" />
    <div class="flex gap-4"><x-botao name="estado" value="aprovado">Aprovar</x-botao><button name="estado" value="recusado" class="text-sm font-bold text-rose-700">Recusar</button></div>
</form>
@endcan
@endsection
