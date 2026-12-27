@props(['nome', 'rotulo', 'valor' => null, 'tipo' => 'text', 'ajuda' => null])
<label class="block text-sm font-semibold">{{ $rotulo }}
    <input type="{{ $tipo }}" name="{{ $nome }}" @if (! in_array($tipo, ['file', 'password'])) value="{{ old($nome, $valor) }}" @endif {{ $attributes->merge(['class' => 'mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-normal']) }}>
    @if ($ajuda)<span class="mt-1 block text-xs font-normal text-slate-500">{{ $ajuda }}</span>@endif
</label>
