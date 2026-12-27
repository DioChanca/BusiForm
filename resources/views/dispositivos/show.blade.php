@extends('layouts.app')

@section('title', 'Dispositivo')

@section('content')
<a href="{{ route('dispositivos.index') }}" class="text-sm font-semibold text-teal-700">← Dispositivos</a>
<h1 class="mb-4 mt-2 font-display text-2xl font-extrabold text-slate-950">{{ $item->nome_dispositivo ?: $item->endereco_ip }}</h1>
<dl class="mb-4 rounded-2xl border border-slate-200 bg-white p-5 text-sm">
<x-detalhe rotulo="Identificador">{{ $item->identificador ?: '—' }}</x-detalhe>
<x-detalhe rotulo="Endereço IP">{{ $item->endereco_ip }}</x-detalhe>
<x-detalhe rotulo="Equipamento">{{ $item->equipamento?->designacao() ?? '—' }}</x-detalhe>
<x-detalhe rotulo="Pessoas associadas">{{ $item->equipamento?->associados() ?? '—' }}</x-detalhe>
<x-detalhe rotulo="Estado">@rotulo($item->estado)</x-detalhe>
<x-detalhe rotulo="Último acesso">{{ $item->ultimo_acesso_em?->emLisboa() ?? '—' }}</x-detalhe>
</dl>
<div class="flex gap-4"><a href="{{ route('dispositivos.edit', $item) }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Editar</a>
<x-remover :acao="route('dispositivos.destroy', $item)" pergunta="Remover este dispositivo?">Remover</x-remover></div>
@endsection
