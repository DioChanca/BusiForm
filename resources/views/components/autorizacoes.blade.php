@props(['item', 'acao', 'pessoas', 'departamentos'])
@if ($item->classificacao === 'restrito')
@can('autorizar', $item)
<section class="mt-6 max-w-xl rounded-2xl border border-slate-200 bg-white p-5">
    <h2 class="font-display text-base font-bold text-slate-900">Quem tem acesso</h2>
    <p class="mt-1 text-xs text-slate-500">Conteúdo restrito: além da chefia do departamento e de quem o criou, só quem estiver abrangido por uma destas linhas.</p>
    <ul class="mt-3 divide-y divide-slate-100 text-sm">
        @forelse ($item->autorizacoes()->with('utilizador.departamento', 'departamento')->get() as $autorizacao)
            <li class="flex items-center justify-between gap-3"><span>{{ $autorizacao->descricao() }}</span>
                <x-remover :acao="route('autorizacoes.destroy', $autorizacao)" pergunta="Retirar este acesso?">Retirar</x-remover></li>
        @empty
            <li class="py-2 text-slate-500">Ainda ninguém foi autorizado.</li>
        @endforelse
    </ul>
    <form method="POST" action="{{ $acao }}" class="mt-4 space-y-3">
        @csrf
        <x-escolha nome="utilizador_id" rotulo="Uma pessoa" :opcoes="$pessoas" vazio="Escolhe" required />
        <x-botao>Dar acesso à pessoa</x-botao>
    </form>
    <form method="POST" action="{{ $acao }}" class="mt-5 space-y-3 border-t border-slate-100 pt-4">
        @csrf
        <x-escolha nome="departamento_id" rotulo="Um grupo: departamento" :opcoes="$departamentos" vazio="Todos os departamentos" />
        <x-escolha nome="funcao" rotulo="Função" :opcoes="['chefe' => 'Só chefes', 'colaborador' => 'Só colaboradores']" vazio="Chefe e colaboradores" />
        <x-botao>Dar acesso ao grupo</x-botao>
    </form>
</section>
@endcan
@endif
