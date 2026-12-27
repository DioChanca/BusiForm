@props(['nome', 'rotulo', 'opcoes', 'valor' => null, 'vazio' => null])
<label class="block text-sm font-semibold">{{ $rotulo }}
    <select name="{{ $nome }}" {{ $attributes->merge(['class' => 'mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-normal']) }}>
        @if ($vazio !== null)<option value="">{{ $vazio }}</option>@endif
        @foreach ($opcoes as $chave => $texto)<option value="{{ $chave }}" @selected((string) old($nome, $valor) === (string) $chave)>{{ $texto }}</option>@endforeach
    </select>
</label>
