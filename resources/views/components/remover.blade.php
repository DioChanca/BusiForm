@props(['acao', 'pergunta', 'metodo' => 'DELETE'])
<form method="POST" action="{{ $acao }}" onsubmit="return confirm(this.dataset.pergunta)" data-pergunta="{{ $pergunta }}">@csrf @method($metodo)<button {{ $attributes->merge(['class' => 'py-2 text-sm font-bold text-rose-700']) }}>{{ $slot }}</button></form>
