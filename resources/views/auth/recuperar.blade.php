@extends('layouts.guest')

@section('title', 'Recuperar acesso')

@section('content')
@if (session('status'))<p role="status" class="mb-4 rounded-xl bg-teal-50 p-3 text-sm text-teal-800">{{ session('status') }}</p>@endif
<p class="mb-4 text-sm"><a class="font-semibold text-teal-700" href="{{ route('login') }}">Voltar ao login</a></p>
<form method="POST" action="{{ route('password.email') }}" class="max-w-xl space-y-4">
    @csrf
    <label class="block text-sm font-semibold">Email ou nome de utilizador<input name="identificador" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></label>
    <button class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Pedir recuperação</button>
</form>
@endsection
