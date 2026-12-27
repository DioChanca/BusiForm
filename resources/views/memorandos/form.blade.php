@extends('layouts.app')

@section('title', 'Memorando')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">{{ $item->exists ? 'Editar memorando' : 'Novo memorando' }}</h1>
<form method="POST" action="{{ $item->exists ? route('memorandos.update', $item) : route('memorandos.store') }}" class="max-w-2xl space-y-4">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <x-campo nome="titulo" rotulo="Título" :valor="$item->titulo" maxlength="255" required />
    <x-area nome="conteudo" rotulo="Conteúdo" :valor="$item->conteudo" linhas="12" required />
    <x-escolha nome="classificacao" rotulo="Classificação" :opcoes="['privado' => 'Privado — só eu', 'restrito' => 'Restrito — eu e quem eu convidar']" :valor="$item->classificacao" />
    <x-botao>Guardar</x-botao>
</form>
@endsection
