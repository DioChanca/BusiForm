@extends('layouts.app')

@section('title', 'Configuração')

@section('content')
<h1 class="mb-4 font-display text-2xl font-extrabold text-slate-950">Configuração</h1>
<form method="POST" action="{{ route('configuracao.update') }}" enctype="multipart/form-data" class="max-w-xl space-y-4">
    @csrf
    @method('PUT')
    <x-campo nome="nome" rotulo="Nome do site" :valor="$valores['nome']" maxlength="60" required />
    <x-campo nome="cor" rotulo="Cor principal" tipo="color" :valor="$valores['cor'] ?? '#0758a3'" style="height:2.75rem" />
    <x-campo nome="logotipo" rotulo="Logótipo" tipo="file" accept=".png,.jpg,.jpeg,.svg" ajuda="PNG, JPG ou SVG, até 5 MB. Deixa vazio para manter o atual." />
    <x-campo nome="icone" rotulo="Ícone" tipo="file" accept=".png,.ico" ajuda="PNG ou ICO, até 1 MB. Deixa vazio para manter o atual." />
    <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="repor" value="1" class="mt-1"> Repor o logótipo, o ícone e a cor originais</label>
    <div class="rounded-2xl border border-slate-200 bg-white p-4">
        <label class="flex items-start gap-2 text-sm font-semibold"><input type="checkbox" name="exigir_dispositivo" value="1" class="mt-1" @checked(old('_token') ? old('exigir_dispositivo') : $valores['exigir_dispositivo'])> Só permitir o login em dispositivos registados</label>
        <p class="mt-2 text-xs leading-5 text-slate-500">Com esta opção ligada, cada pessoa só entra a partir de um dispositivo aprovado (reconhecido pelo IP fixo) cujo equipamento lhe esteja associado. Uma tentativa num dispositivo desconhecido cria um registo pendente em Dispositivos e avisa o gestor. Os acessos feitos no próprio servidor são sempre aceites.</p>
    </div>
    <x-botao>Guardar</x-botao>
</form>
@endsection
