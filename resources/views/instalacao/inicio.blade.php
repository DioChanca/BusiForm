@extends('layouts.instalacao', ['passo' => 1])

@section('title', 'Boas-vindas')

@section('content')
    <h1 class="font-display text-3xl font-extrabold tracking-tight text-slate-950">Bem-vindo ao BusiForm</h1>
    <p class="mt-3 text-sm leading-6 text-slate-600">Vamos preparar a plataforma para a primeira utilização. Vais precisar dos dados de ligação ao servidor MySQL.</p>
    <div class="mt-6 rounded-xl bg-teal-50 p-4 text-sm leading-6 text-teal-900">
        O assistente cria a base de dados se necessário e executa as migrações para preparar as tabelas.
    </div>
    <a href="{{ route('install.configuracao') }}" class="mt-7 inline-flex rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white hover:bg-teal-800">Começar instalação</a>
@endsection
