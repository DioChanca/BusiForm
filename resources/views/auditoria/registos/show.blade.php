@extends('layouts.app')

@section('title', 'Registo')

@section('content')
<a href="{{ route('auditoria.registos.index') }}" class="text-sm font-semibold text-teal-700">← Registos</a>
<h1 class="mb-4 mt-2 font-display text-2xl font-extrabold text-slate-950">{{ $item->descricao() }}</h1>
<dl class="mb-4 rounded-2xl border border-slate-200 bg-white p-5 text-sm">
<x-detalhe rotulo="Quem">{{ $item->ator?->identificacao() }}</x-detalhe>
<x-detalhe rotulo="Data">{{ $item->created_at->emLisboa('d/m/Y H:i:s') }}</x-detalhe>
<x-detalhe rotulo="IP">{{ $item->endereco_ip }}</x-detalhe>
@if ($item->alvo_type)<x-detalhe rotulo="Sobre">{{ class_basename($item->alvo_type) }} n.º {{ $item->alvo_id }}</x-detalhe>@endif
@foreach ($item->contexto ?? [] as $chave => $valor)
@if ($valor !== null)<x-detalhe :rotulo="\App\Support\Rotulo::de($chave)">{{ is_scalar($valor) ? $valor : json_encode($valor, JSON_UNESCAPED_UNICODE) }}</x-detalhe>@endif
@endforeach
</dl>
@endsection
