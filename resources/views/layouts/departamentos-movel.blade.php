@php
    $eu = auth()->user();
    $abrePagina = fn ($d) => $eu->perfil === 'administrador' || ($eu->perfil !== 'gestor' && $eu->departamento_id === $d->id);
@endphp
@if ($departamentos->isNotEmpty())
{{-- Telemóvel: um só menu recolhível. --}}
<details class="border-b border-slate-200 bg-white px-4 py-2 lg:hidden">
    <summary class="cursor-pointer px-3 py-2 text-sm font-bold text-slate-700">Departamentos e subsecções</summary>
    @foreach ($departamentos as $departamento)
    <details name="menu-departamentos-movel" class="border-t border-slate-100">
        <summary class="cursor-pointer px-3 py-3 text-sm {{ $departamento->id === $departamentoAtual ? 'font-bold text-teal-800' : 'font-semibold text-slate-600' }}">{{ $departamento->nome }}</summary>
        <div class="px-4 pb-3">
            @if ($abrePagina($departamento))<a href="{{ route('departamentos.show', $departamento) }}" class="block px-2 py-1.5 text-sm font-bold text-teal-700">Página do departamento →</a>@endif
            @if ($porPai->has('d'.$departamento->id))
            @include('layouts.subsecoes', ['chave' => 'd'.$departamento->id, 'nivel' => 0])
            @else
            <p class="px-2 text-sm text-slate-500">Sem subsecções disponíveis para ti.</p>
            @endif
        </div>
    </details>
    @endforeach
</details>
@endif