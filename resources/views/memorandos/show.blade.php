@extends('layouts.app')

@section('title', $item->titulo)

@section('content')
<a href="{{ route('memorandos.index') }}" class="text-sm font-semibold text-teal-700">← Memorandos</a>
<h1 class="mt-2 break-words font-display text-2xl font-extrabold text-slate-950">{{ $item->titulo }}</h1>
<p class="mt-1 text-sm text-slate-500">{{ $item->autor?->identificacao() }} · @rotulo($item->classificacao) · versão {{ $item->versao }} · {{ $item->fixado_em ? 'final, fixada em '.$item->fixado_em->emLisboa() : 'em curso' }}</p>
<p id="novidades" role="status" hidden class="mt-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-900">Há alterações neste memorando. <a href="{{ route('memorandos.show', $item) }}" class="font-bold underline">Atualizar a página</a></p>
<article class="mt-4 whitespace-pre-wrap break-words rounded-2xl border border-slate-200 bg-white p-5 text-sm leading-6">{{ $item->conteudo }}</article>

@can('delete', $item)
<div class="mt-4 flex flex-wrap items-center gap-4">
    @can('update', $item)
    <a href="{{ route('memorandos.edit', $item) }}" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Editar</a>
    <x-remover :acao="route('memorandos.finalizar', $item)" metodo="POST" pergunta="Fixar a versão final? Depois já ninguém pode alterar o texto nem deixar sugestões." class="!text-teal-700">Fixar versão final</x-remover>
    @endcan
    <x-remover :acao="route('memorandos.destroy', $item)" pergunta="Arquivar este memorando? Deixa de aparecer para todos.">Arquivar</x-remover>
</div>
@endcan

@if ($item->classificacao === 'restrito')
<div class="mt-7 grid items-start gap-6 xl:grid-cols-[1.4fr_.8fr]">
<section>
    <h2 class="font-display text-base font-bold text-slate-900">Ramos de sugestões</h2>
    @forelse ($item->ramos as $ramo)
        <div class="mt-3 rounded-2xl border border-slate-200 bg-white p-4 text-sm"><p class="text-xs text-slate-500">{{ $ramo->participante->utilizador?->identificacao() }} · versão {{ $ramo->versao }} · {{ $ramo->updated_at->emLisboa() }}</p><p class="mt-2 whitespace-pre-wrap break-words">{{ $ramo->conteudo }}</p></div>
    @empty
        <p class="mt-2 text-sm text-slate-500">Ainda não há sugestões.</p>
    @endforelse
    @can('sugerir', $item)
    <form method="POST" action="{{ route('memorandos.ramos.store', $item) }}" class="mt-5 space-y-3">
        @csrf
        <x-area nome="conteudo" rotulo="O meu ramo" :valor="$meuRamo?->conteudo" linhas="8" required />
        <x-botao>Guardar sugestões</x-botao>
    </form>
    @endcan
</section>
<section class="rounded-2xl border border-slate-200 bg-white p-5 text-sm">
    <h2 class="font-display text-base font-bold text-slate-900">Participantes</h2>
    <ul class="mt-2 divide-y divide-slate-100">
    @forelse ($item->participantes as $participante)
        <li class="flex min-h-10 items-center justify-between gap-3"><span>{{ $participante->utilizador?->identificacao() }}</span>
        @can('update', $item)<x-remover :acao="route('memorandos.participantes.destroy', [$item, $participante])" pergunta="Remover esta pessoa e as sugestões que deixou?">Remover</x-remover>@endcan</li>
    @empty
        <li class="py-2 text-slate-500">Ainda não convidaste ninguém.</li>
    @endforelse
    </ul>
    @can('update', $item)
    <form method="POST" action="{{ route('memorandos.participantes.store', $item) }}" class="mt-4 space-y-3">
        @csrf
        <x-escolha nome="utilizador_id" rotulo="Pessoa" :opcoes="$pessoas" vazio="Nenhuma" />
        <x-escolha nome="departamento_id" rotulo="Todas as pessoas atuais do departamento" :opcoes="$departamentos" vazio="Nenhum" />
        <x-botao>Convidar</x-botao>
    </form>
    @endcan
</section>
</div>
<script>
    (() => {
        const atual = @json($item->assinatura());
        const verificar = setInterval(async () => {
            if (document.hidden) return;
            try {
                const resposta = await fetch(@json(route('memorandos.versao', $item, false)), { headers: { Accept: 'application/json' } });
                if (!resposta.ok) return clearInterval(verificar);
                if ((await resposta.json()).assinatura !== atual) {
                    document.getElementById('novidades').hidden = false;
                    clearInterval(verificar);
                }
            } catch { /* sem ligação: tenta de novo na próxima vez */ }
        }, 10000);
    })();
</script>
@endif
@endsection
