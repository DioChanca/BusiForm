@extends('layouts.app')

@section('title', 'Documento')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">{{ $item->exists ? 'Editar documento' : 'Publicar documento' }}</h1>
@if (! $item->exists && auth()->user()->perfil === 'administrador' && $subsecoes->isEmpty())
    <p class="mb-4 max-w-xl rounded-xl bg-amber-50 p-3 text-sm text-amber-900">Ainda não existem subsecções. O chefe de um departamento tem de criar a primeira para poderes publicar documentos.</p>
@endif
<form method="POST" action="{{ $item->exists ? route('documentos.update', $item) : route('documentos.store') }}" enctype="multipart/form-data" class="max-w-xl space-y-4">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <x-campo nome="titulo" rotulo="Título" :valor="$item->titulo" maxlength="200" required />
    <x-area nome="descricao" rotulo="Descrição" :valor="$item->descricao" linhas="4" />
    <x-escolha nome="classificacao" rotulo="Classificação" :opcoes="['publico' => 'Público — toda a empresa', 'privado' => 'Privado — só o departamento', 'restrito' => 'Restrito — só quem for autorizado']" :valor="$item->classificacao ?? 'publico'" />
    <x-escolha nome="subsecao_id" rotulo="Subsecção" :opcoes="$subsecoes" :valor="$item->subsecao_id" vazio="Nenhuma" />
    <p class="text-xs text-slate-500">O documento nunca fica menos restrito do que a subsecção onde está.</p>
    <x-campo nome="ficheiro" :rotulo="$item->exists ? 'Substituir ficheiro (opcional)' : 'Ficheiro'" tipo="file" accept=".png,.jpg,.jpeg,.pdf,.mp4,.webm,.mp3,.wav,.ogg,.m4a" :required="! $item->exists" :ajuda="$item->exists ? 'A versão atual segue para o arquivo.' : 'Imagem, PDF, vídeo ou áudio, até 1 GB.'" />
    <x-botao>Guardar</x-botao>
</form>
@endsection
