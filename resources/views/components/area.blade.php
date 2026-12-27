@props(['nome', 'rotulo', 'valor' => null, 'linhas' => 6])
<label class="block text-sm font-semibold">{{ $rotulo }}
    <textarea name="{{ $nome }}" rows="{{ $linhas }}" {{ $attributes->merge(['class' => 'mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-normal']) }}>{{ old($nome, $valor) }}</textarea>
</label>
