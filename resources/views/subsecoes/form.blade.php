@extends('layouts.app')

@section('title', 'Subsecção')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">{{ $item->exists ? 'Editar '.$item->nome : 'Nova subsecção' }}</h1>
<form method="POST" action="{{ $item->exists ? route('subsecoes.update', $item) : route('subsecoes.store') }}" class="max-w-3xl space-y-4">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    @if (auth()->user()->perfil !== 'departamento')
    <x-campo nome="nome" rotulo="Nome" :valor="$item->nome" maxlength="160" required />
    <x-escolha nome="subsecao_pai_id" rotulo="Dentro de" :opcoes="$subsecoes" :valor="$item->subsecao_pai_id" vazio="Primeiro nível do departamento" />
    <x-escolha nome="classificacao" rotulo="Classificação" :opcoes="['publico' => 'Público — toda a empresa', 'privado' => 'Privado — só o departamento', 'restrito' => 'Restrito — só quem for autorizado']" :valor="$item->classificacao" />
    <x-campo nome="ordem" rotulo="Ordem" tipo="number" min="0" max="9999" :valor="$item->ordem" />
    @endif
    <x-editor nome="conteudo" rotulo="Conteúdo" :html="$texto" />
    <x-botao>Guardar</x-botao>
</form>
@endsection
