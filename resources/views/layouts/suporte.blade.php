<aside class="rounded-2xl border border-teal-100 bg-teal-50 p-4" role="note">
    <p class="text-sm font-bold text-teal-900">{{ $titulo ?? 'Precisas de ajuda?' }}</p>
    <p class="mt-1 text-sm leading-6 text-teal-900/70">{{ $mensagem ?? 'Abre um pedido de suporte para contactar a equipa responsável.' }}</p>
    @if (!empty($ligacao))<a href="{{ $ligacao }}" class="mt-3 inline-flex text-sm font-bold text-teal-800 hover:text-teal-950">{{ $textoLigacao ?? 'Abrir pedido' }} <span class="ml-1">→</span></a>@endif
</aside>
