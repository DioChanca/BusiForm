@extends('layouts.app')

@section('title', 'Pedido')

@section('content')
<a href="{{ route('tickets.index') }}" class="text-sm font-semibold text-teal-700">← Pedidos de suporte</a>
@can('verConversa', $item)<h1 class="mt-2 break-words font-display text-2xl font-extrabold text-slate-950">{{ $item->assunto }}</h1>
@else<h1 class="mt-2 font-display text-2xl font-extrabold text-slate-950">Pedido de suporte</h1>@endcan
<p class="mt-1 text-sm text-slate-500">{{ $item->numero }}</p>
<dl class="mt-4 grid gap-x-6 rounded-2xl border border-slate-200 bg-white p-5 text-sm sm:grid-cols-2 lg:grid-cols-4">
<div><x-detalhe rotulo="Estado">@rotulo($item->estado)</x-detalhe></div>
<div><x-detalhe rotulo="Responsável">{{ $item->responsavel?->identificacao() ?? 'Por assumir' }}</x-detalhe></div>
<div><x-detalhe rotulo="Destino">{{ $item->destinatarios->map->identificacao()->prepend($item->departamentoDestino?->nome)->filter()->join(', ') ?: '—' }}</x-detalhe></div>
<div><x-detalhe rotulo="Prazo">{{ $item->prazo_em ? $item->prazo_em->emLisboa('d/m/Y').' · Urgente · '.['dentro_do_prazo' => 'Dentro do prazo', 'atrasado' => 'Atrasado', 'fechado_no_prazo' => 'Fechado no prazo', 'fechado_fora_do_prazo' => 'Fechado fora do prazo'][$item->situacaoPrazo()] : 'Sem prazo' }}</x-detalhe></div>
</dl>

@can('verConversa', $item)
@if ($item->equipamentos->isNotEmpty())<p class="mt-4 text-sm"><strong>Equipamento:</strong> {{ $item->equipamentos->map->designacao()->join(', ') }}</p>@endif
<h2 class="mt-6 font-display text-base font-bold text-slate-900">Conversa</h2>
<div class="mt-2 max-w-3xl space-y-3 text-sm">
    <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-xs text-slate-500">{{ $item->autor?->identificacao() }} · {{ $item->created_at->emLisboa() }}</p><p class="mt-2 whitespace-pre-wrap break-words">{{ $item->descricao }}</p></div>
    @foreach ($item->mensagens()->with('autor.departamento')->get() as $m)
    <div class="rounded-2xl border border-slate-200 p-4 {{ $m->autor_id === auth()->id() ? 'bg-teal-50' : 'bg-white' }}"><p class="text-xs text-slate-500">{{ $m->autor?->identificacao() }} · {{ $m->created_at->emLisboa() }}</p><p class="mt-2 whitespace-pre-wrap break-words">{{ $m->conteudo }}</p></div>
    @endforeach
</div>
@if ($item->anexos->isNotEmpty())
<h2 class="mt-6 font-display text-base font-bold text-slate-900">Anexos</h2>
<div class="mt-2 flex flex-wrap gap-3">@foreach ($item->anexos as $anexo)<a href="{{ route('anexos.show', $anexo) }}" target="_blank">@if ($anexo->mime_type === 'application/pdf')<span class="grid size-32 place-content-center gap-1 rounded-xl border border-slate-200 bg-white p-2 text-center text-xs text-slate-600"><span class="font-display text-lg font-extrabold text-rose-700">PDF</span><span class="line-clamp-3 break-all">{{ $anexo->nome_original }}</span></span>@else<img src="{{ route('anexos.show', $anexo) }}" alt="{{ $anexo->nome_original }}" loading="lazy" class="size-32 rounded-xl border border-slate-200 object-cover">@endif</a>@endforeach</div>
@endif
@else
<p class="mt-4 text-sm text-slate-500">Podes acompanhar o estado deste pedido. O assunto e a conversa só são visíveis para quem participa.</p>
@endcan

@can('responder', $item)
<form method="POST" action="{{ route('tickets.mensagens.store', $item) }}" enctype="multipart/form-data" class="mt-6 max-w-3xl space-y-3">
    @csrf
    <x-area nome="conteudo" rotulo="Responder" linhas="4" required />
    <x-campo nome="anexos[]" rotulo="Anexos (opcional)" tipo="file" multiple accept="image/png,image/jpeg,application/pdf" ajuda="Até 5 ficheiros PNG, JPG ou PDF, com 5 MB cada." />
    <x-botao>Enviar resposta</x-botao>
</form>
@endcan

@can('tratar', $item)
<section class="mt-8 max-w-3xl rounded-2xl border border-slate-200 bg-white p-5">
    <h2 class="font-display text-base font-bold text-slate-900">Tratar o pedido</h2>
    <div class="mt-3 flex flex-wrap items-center gap-4">
        @unless ($item->responsavel)<form method="POST" action="{{ route('tickets.assumir', $item) }}">@csrf<x-botao>Assumir</x-botao></form>@endunless
        @if ($item->estado === 'pendente')<form method="POST" action="{{ route('tickets.retomar', $item) }}">@csrf<x-botao>Já não falta nada</x-botao></form>@endif
        <x-remover :acao="route('tickets.fechar', $item)" metodo="POST" pergunta="Fechar este pedido? Um pedido fechado não pode ser reaberto.">Fechar pedido</x-remover>
    </div>
    @if ($item->estado === 'aberto')
    <form method="POST" action="{{ route('tickets.pendente', $item) }}" class="mt-5 space-y-3 border-t border-slate-100 pt-4">
        @csrf
        <x-area nome="falta" rotulo="O que falta para avançar?" linhas="2" required />
        <x-botao>Marcar como pendente</x-botao>
    </form>
    @endif
    <form method="POST" action="{{ route('tickets.transferir', $item) }}" class="mt-5 space-y-3 border-t border-slate-100 pt-4">
        @csrf
        <x-escolha nome="responsavel_id" rotulo="Transferir para uma pessoa" :opcoes="$utilizadores" vazio="Nenhuma" />
        <x-escolha nome="departamento_destino_id" rotulo="Ou para um departamento" :opcoes="$departamentos" vazio="Nenhum" />
        <x-botao>Transferir</x-botao>
    </form>
</section>
@endcan
@endsection
