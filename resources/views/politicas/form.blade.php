@extends('layouts.app')

@section('title', 'Política')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">{{ $item->exists ? 'Editar política' : 'Nova política' }}</h1>
<form method="POST" action="{{ $item->exists ? route('politicas.update', $item) : route('politicas.store') }}" class="max-w-2xl space-y-4">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <x-campo nome="titulo" rotulo="Título" :valor="$item->titulo" maxlength="255" required />
    <x-area nome="conteudo" rotulo="Conteúdo" :valor="$item->conteudo" linhas="12" required />
    <x-escolha nome="classificacao" rotulo="Quem pode ler" :valor="$item->classificacao" :opcoes="[
        'publico' => 'Público: todos os colaboradores, na página principal',
        'privado' => auth()->user()->perfil === 'administrador' ? 'Privado: só a administração' : 'Privado: só o departamento '.auth()->user()->departamento?->nome,
        'restrito' => 'Restrito: só as pessoas e os departamentos que eu escolher a seguir',
    ]" />
    <x-botao>Guardar</x-botao>
</form>
@endsection
