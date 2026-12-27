@extends('layouts.instalacao', ['passo' => 4])

@section('title', 'Instalação concluída')

@section('content')
    <h1 class="font-display text-3xl font-extrabold tracking-tight text-slate-950">Instalação concluída</h1>
    <p class="mt-3 text-sm leading-6 text-slate-600">A base de dados está preparada e a conta de Gestor foi criada.</p>
    <a href="{{ route('login') }}" class="mt-7 inline-flex rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white hover:bg-teal-800">Ir para o login</a>
@endsection
