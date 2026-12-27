@extends('layouts.app')

@section('title', 'O meu perfil')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">O meu perfil</h1>
<div class="grid gap-6 xl:grid-cols-2">
<section class="rounded-2xl border border-slate-200 bg-white p-5">
    <p class="mb-4 text-sm text-slate-500">{{ $item->nome_utilizador }} · @rotulo($item->perfil) {{ $item->departamento ? '· '.$item->departamento->nome : '' }}</p>
    @if ($pendente)
        <p class="mb-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-900">Tens um pedido de alteração à espera de aprovação. <a class="font-bold underline" href="{{ route('pedidos-perfil.show', $pendente) }}">Ver pedido</a></p>
    @else
    <form method="POST" action="{{ route('perfil.update') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <x-campo nome="nome" rotulo="Nome completo" :valor="$item->nome" required />
        <x-campo nome="email" rotulo="Email" tipo="email" :valor="$item->email" required />
        <x-campo nome="telefone" rotulo="Telefone" :valor="$item->telefone" />
        <x-campo nome="foto" rotulo="Foto" tipo="file" accept="image/png,image/jpeg" ajuda="PNG ou JPG, até 2 MB." />
        <x-botao>Pedir alteração</x-botao>
        <p class="text-xs text-slate-500">As alterações só ficam ativas depois de aprovadas.</p>
    </form>
    @endif
    <div class="mt-5 flex gap-5 text-sm font-semibold text-teal-700"><a href="{{ route('password.change') }}">Alterar palavra-passe</a><a href="{{ route('pedidos-perfil.index') }}">Pedidos de alteração</a></div>
</section>
<section class="rounded-2xl border border-slate-200 bg-white p-5">
    <h2 class="font-display text-base font-bold text-slate-900">Os meus equipamentos</h2>
    <ul class="mt-3 divide-y divide-slate-100 text-sm">
        @forelse ($item->equipamentosAtivos()->with('tipo')->get() as $equipamento)
            <li class="py-2">{{ $equipamento->designacao() }} <span class="text-slate-500">· @rotulo($equipamento->estado)</span></li>
        @empty
            <li class="py-2 text-slate-500">Não tens equipamentos associados.</li>
        @endforelse
    </ul>
</section>
</div>
@endsection
