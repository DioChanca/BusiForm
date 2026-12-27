@extends('layouts.app')

@section('title', 'Equipamento')

@section('content')
<a href="{{ route('equipamentos.index') }}" class="text-sm font-semibold text-teal-700">← Equipamentos</a>
<h1 class="mb-4 mt-2 font-display text-2xl font-extrabold text-slate-950">{{ $item->designacao() }}</h1>
<div class="grid items-start gap-6 xl:grid-cols-2">
<dl class="rounded-2xl border border-slate-200 bg-white p-5 text-sm">
<x-detalhe rotulo="Departamento">{{ $item->departamento?->nome ?? '—' }}</x-detalhe>
<x-detalhe rotulo="Endereço IP">{{ $item->endereco_ip ?? '—' }}</x-detalhe>
<x-detalhe rotulo="Estado">@rotulo($item->estado)</x-detalhe>
<x-detalhe rotulo="Data de aquisição">{{ $item->data_aquisicao?->format('d/m/Y') ?? '—' }}</x-detalhe>
<x-detalhe rotulo="Fornecedor">{{ $item->fornecedor ?? '—' }}</x-detalhe>
<x-detalhe rotulo="Garantia até">{{ $item->garantia_ate?->format('d/m/Y') ?? '—' }}</x-detalhe>
<x-detalhe rotulo="Fatura">@if ($item->fatura_caminho)<a class="font-semibold text-teal-700" href="{{ route('equipamentos.fatura', $item) }}" target="_blank">Abrir fatura</a>@else—@endif</x-detalhe>
<x-detalhe rotulo="Dispositivo registado">{{ $item->dispositivo ? $item->dispositivo->endereco_ip.' ('.\App\Support\Rotulo::de($item->dispositivo->estado).')' : '—' }}</x-detalhe>
<x-detalhe rotulo="Pedidos de suporte">{{ $item->tickets->map(fn ($t) => $t->numero.' ('.\App\Support\Rotulo::de($t->estado).')')->join("\n") ?: '—' }}</x-detalhe>
</dl>
<div class="space-y-6">
<section class="rounded-2xl border border-slate-200 bg-white p-5 text-sm">
    <h2 class="font-display text-base font-bold text-slate-900">Pessoas associadas</h2>
    <ul class="mt-2 divide-y divide-slate-100">
    @if ($item->todo_departamento)
        <li class="flex items-center justify-between gap-3"><span>{{ $item->associados() }}</span><x-remover :acao="route('equipamentos.departamento.destroy', $item)" pergunta="Terminar esta associação?">Remover</x-remover></li>
    @else
    @forelse ($item->utilizadoresAtivos as $pessoa)
        <li class="flex items-center justify-between gap-3"><span>{{ $pessoa->identificacao() }}</span><x-remover :acao="route('equipamentos.utilizadores.destroy', [$item, $pessoa])" pergunta="Terminar esta associação?">Remover</x-remover></li>
    @empty
        <li class="py-2 text-slate-500">Ninguém está associado.</li>
    @endforelse
    @endif
    </ul>
    @if (! $item->todo_departamento && ($item->tipo->modo_associacao === 'departamento' || $item->utilizadoresAtivos->isEmpty()))
    <form method="POST" action="{{ route('equipamentos.utilizadores.store', $item) }}" class="mt-4 space-y-3">
        @csrf
        <x-escolha nome="utilizador_id" rotulo="Associar" :opcoes="($item->departamento_id && $item->tipo->modo_associacao === 'departamento' ? ['departamento' => 'Todo o departamento'] : []) + $pessoas->all()" vazio="Escolhe" required />
        <x-botao>Associar</x-botao>
    </form>
    @endif
</section>
<section class="rounded-2xl border border-slate-200 bg-white p-5 text-sm">
    <h2 class="font-display text-base font-bold text-slate-900">Reparações</h2>
    @if ($aberta = $item->reparacaoAberta)
    <dl class="mt-3 rounded-xl bg-amber-50 p-4">
        <x-detalhe rotulo="Onde está">{{ $aberta->onde() }}</x-detalhe>
        <x-detalhe rotulo="Avaria">{{ $aberta->avaria }}</x-detalhe>
        <x-detalhe rotulo="Enviado em">{{ $aberta->enviado_em->format('d/m/Y') }}</x-detalhe>
        <x-detalhe rotulo="Conclusão prevista">{{ $aberta->previsto_em?->format('d/m/Y') ?? 'Sem data' }}</x-detalhe>
    </dl>
    <form method="POST" action="{{ route('equipamentos.reparacoes.concluir', $item) }}" class="mt-4 space-y-3">
        @csrf @method('PATCH')
        <x-campo nome="concluida_em" rotulo="Data de conclusão" tipo="date" :valor="now('Europe/Lisbon')->toDateString()" :min="$aberta->enviado_em->toDateString()" :max="now('Europe/Lisbon')->toDateString()" required />
        <x-area nome="resultado" rotulo="O que foi feito (opcional)" />
        <x-escolha nome="estado_final" rotulo="Como fica o equipamento" :opcoes="\App\Support\Rotulo::lista(['ativo', 'armazem', 'abatido'])" />
        <x-botao>Concluir reparação</x-botao>
    </form>
    @elseif ($item->estado !== 'abatido')
    <details class="mt-3" @if (old('avaria') !== null || $item->estado === 'em_reparacao') open @endif><summary class="cursor-pointer font-bold text-teal-700">Enviar para reparação</summary>
    <form method="POST" action="{{ route('equipamentos.reparacoes.store', $item) }}" class="mt-3 space-y-3">
        @csrf
        @include('equipamentos._reparacao')
        <x-botao>Registar reparação</x-botao>
    </form></details>
    @endif
    @php($historico = $item->reparacoes->whereNotNull('concluida_em'))
    @if ($historico->isNotEmpty())
    <h3 class="mt-5 font-bold">Histórico</h3>
    <ul class="mt-1 divide-y divide-slate-100">
    @foreach ($historico as $reparacao)
        <li class="py-2"><p class="text-xs text-slate-500">{{ $reparacao->enviado_em->format('d/m/Y') }} a {{ $reparacao->concluida_em->format('d/m/Y') }} · {{ $reparacao->onde() }}</p><p class="whitespace-pre-wrap break-words">{{ $reparacao->avaria }}</p>@if ($reparacao->resultado)<p class="whitespace-pre-wrap break-words text-slate-600">Resultado: {{ $reparacao->resultado }}</p>@endif</li>
    @endforeach
    </ul>
    @endif
</section>
</div>
</div>
<div class="mt-5 flex gap-4"><a href="{{ route('equipamentos.edit', $item) }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Editar</a>
<x-remover :acao="route('equipamentos.destroy', $item)" pergunta="Arquivar este equipamento e terminar as associações?">Arquivar</x-remover></div>
@endsection
