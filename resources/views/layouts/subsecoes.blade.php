{{-- Uma subsecção por linha, com as que estão dentro dela logo abaixo. --}}
<ul class="{{ $nivel ? 'ml-3 border-l border-slate-200 pl-2' : '' }}">
    @foreach ($porPai->get($chave, []) as $subsecao)
    <li class="{{ $nivel ? '' : 'break-inside-avoid pb-2' }}">
        <a href="{{ route('subsecoes.show', $subsecao) }}" @if ($subsecao->id === $subsecaoAtual) aria-current="page" @endif class="block break-words rounded-lg px-2 py-1.5 text-sm hover:bg-teal-50 hover:text-teal-800 {{ $subsecao->id === $subsecaoAtual ? 'bg-teal-50 font-bold text-teal-800' : ($nivel ? 'text-slate-600' : 'font-semibold text-slate-800') }}">{{ $subsecao->nome }}</a>
        @if ($porPai->has($subsecao->id)) @include('layouts.subsecoes', ['chave' => $subsecao->id, 'nivel' => $nivel + 1]) @endif
    </li>
    @endforeach
</ul>