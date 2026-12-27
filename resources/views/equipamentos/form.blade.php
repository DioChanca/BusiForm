@extends('layouts.app')

@section('title', 'Equipamento')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">{{ $item->exists ? 'Editar equipamento' : 'Novo equipamento' }}</h1>
@if ($tipos->isEmpty())<p class="mb-4 max-w-xl rounded-xl bg-amber-50 p-3 text-sm text-amber-900">Cria primeiro um <a class="font-bold underline" href="{{ route('tipos-equipamento.create') }}">tipo de equipamento</a>.</p>@endif
<form method="POST" action="{{ $item->exists ? route('equipamentos.update', $item) : route('equipamentos.store') }}" enctype="multipart/form-data" class="max-w-xl space-y-4">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <x-escolha nome="tipo_equipamento_id" rotulo="Tipo" :opcoes="$tipos->pluck('nome', 'id')" :valor="$item->tipo_equipamento_id" vazio="Escolhe" required />
    <x-escolha nome="departamento_id" rotulo="Departamento" :opcoes="$departamentos" :valor="$item->departamento_id" vazio="Nenhum" />
    @unless ($item->exists)
    <p data-sem-departamento @if (old('departamento_id')) hidden @endif class="-mt-2 text-xs text-slate-500">Escolhe um departamento para associares pessoas.</p>
    <fieldset data-uma-pessoa="{{ $tipos->where('modo_associacao', 'pessoa')->pluck('id')->join(',') }}" @unless (old('departamento_id')) hidden @endunless><legend class="text-sm font-semibold">Pessoas associadas (opcional)</legend>
        <div class="mt-1 max-h-44 overflow-y-auto rounded-xl border border-slate-300 bg-white p-2 text-sm">
            <label class="flex items-center gap-2 border-b border-slate-100 px-1 pb-2 pt-1 font-bold"><input type="checkbox" name="todo_departamento" value="1" @checked(old('todo_departamento'))> Todo o departamento</label>
            @foreach ($pessoas as $pessoa)<label class="flex items-center gap-2 px-1 py-1"><input type="checkbox" name="pessoas[]" value="{{ $pessoa->id }}" data-departamento="{{ $pessoa->departamento_id }}" @checked(in_array($pessoa->id, old('pessoas', [])))> {{ $pessoa->identificacao() }}</label>
            @endforeach
            <p data-sem-pessoas @if ($pessoas->isNotEmpty()) hidden @endif class="px-1 py-1 text-slate-500">Não há pessoas neste departamento.</p>
        </div>
        <p class="mt-1 text-xs text-slate-500">Um tipo "de uma pessoa" aceita só uma; um tipo "de um departamento" aceita várias ou todo o departamento.</p>
    </fieldset>
    @endunless
    <x-campo nome="marca" rotulo="Marca" :valor="$item->marca" required />
    <x-campo nome="modelo" rotulo="Modelo" :valor="$item->modelo" />
    <x-campo nome="numero_serie" rotulo="Número de série" :valor="$item->numero_serie" />
    <x-campo nome="endereco_ip" rotulo="Endereço IP" :valor="$item->endereco_ip" />
    @if ($item->reparacaoAberta)
    <p class="rounded-xl bg-amber-50 p-3 text-sm text-amber-900">Em reparação ({{ $item->reparacaoAberta->onde() }}). Para mudar o estado, conclui a reparação na <a class="font-bold underline" href="{{ route('equipamentos.show', $item) }}">página do equipamento</a>.</p>
    @else
    <x-escolha nome="estado" rotulo="Estado" :opcoes="\App\Support\Rotulo::lista(\App\Http\Controllers\EquipamentoController::ESTADOS)" :valor="$item->estado" />
    <fieldset data-visivel-se="estado=em_reparacao" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-4">
        <legend class="px-1 text-sm font-bold">Reparação</legend>
        @include('equipamentos._reparacao')
    </fieldset>
    @endif
    <x-campo nome="data_aquisicao" rotulo="Data de aquisição" tipo="date" :valor="$item->data_aquisicao?->format('Y-m-d')" />
    <x-campo nome="fornecedor" rotulo="Fornecedor" :valor="$item->fornecedor" />
    <x-campo nome="garantia_ate" rotulo="Garantia até" tipo="date" :valor="$item->garantia_ate?->format('Y-m-d')" />
    <x-campo nome="fatura" :rotulo="$item->fatura_caminho ? 'Substituir fatura (opcional)' : 'Fatura (opcional)'" tipo="file" accept=".pdf,.png,.jpg,.jpeg" ajuda="PDF, PNG ou JPG, até 10 MB." />
    @if ($item->fatura_caminho)
    <p class="text-sm"><a class="font-semibold text-teal-700" href="{{ route('equipamentos.fatura', $item) }}" target="_blank">Ver fatura atual</a></p>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="retirar_fatura" value="1"> Retirar a fatura atual</label>
    @endif
    <x-botao>Guardar</x-botao>
</form>
@endsection
