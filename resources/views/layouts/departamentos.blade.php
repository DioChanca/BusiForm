@php
    $eu = auth()->user();
    $abrePagina = fn ($d) => $eu->perfil === 'administrador' || ($eu->perfil !== 'gestor' && $eu->departamento_id === $d->id);
@endphp
@if ($departamentos->isNotEmpty())
{{-- Computador: um menu por departamento, no cabeçalho. O painel ocupa a largura do cabeçalho. --}}
<nav class="flex flex-wrap gap-2" aria-label="Departamentos" data-menus>
    @foreach ($departamentos as $departamento)
    <details name="menu-departamentos" class="group">
        <summary class="flex cursor-pointer list-none items-center gap-1.5 rounded-xl px-4 py-2.5 text-sm font-bold transition group-open:bg-teal-700 group-open:text-white [&::-webkit-details-marker]:hidden {{ $departamento->id === $departamentoAtual ? 'bg-teal-700 text-white' : 'bg-teal-50 text-teal-800 hover:bg-teal-100' }}">{{ $departamento->nome }} <span aria-hidden="true" class="text-[10px] transition group-open:rotate-180">▼</span></summary>
        <div class="absolute inset-x-0 top-full max-h-[70vh] overflow-y-auto border-b border-slate-200 bg-white px-8 py-5 shadow-lg">
            <div class="mb-3 flex flex-wrap items-center gap-4 text-sm font-bold text-teal-700">
                <span class="font-display text-base text-slate-950">{{ $departamento->nome }}</span>
                @if ($abrePagina($departamento))<a href="{{ route('departamentos.show', $departamento) }}">Página do departamento →</a>@endif
                @if ($eu->dirige($departamento->id))<a href="{{ route('subsecoes.create') }}">＋ Nova subsecção</a>@endif
            </div>
            @if ($porPai->has('d'.$departamento->id))
            <div class="[&>ul]:columns-2 [&>ul]:gap-8 xl:[&>ul]:columns-3">@include('layouts.subsecoes', ['chave' => 'd'.$departamento->id, 'nivel' => 0])</div>
            @else
            <p class="text-sm text-slate-500">Sem subsecções disponíveis para ti.</p>
            @endif
        </div>
    </details>
    @endforeach
</nav>
@else
<p class="text-sm text-slate-500">Espaço de trabalho</p>
@endif
