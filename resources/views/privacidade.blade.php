@extends('layouts.guest')

@section('title', 'Privacidade')

@section('content')
<section class="rounded-3xl border border-slate-200/80 bg-white p-7 text-sm leading-6 text-slate-600 shadow-xl shadow-slate-900/[.04] sm:p-9">
    <h1 class="font-display text-2xl font-extrabold tracking-tight text-slate-950">Privacidade</h1>
    @foreach ([
        'Que dados são guardados' => 'Nome, email, telefone, foto, departamento, equipamentos associados, endereços IP e registos de ações.',
        'Para que servem' => 'Gerir contas e acessos, tratar pedidos de suporte e garantir a segurança da plataforma.',
        'Quem os vê' => 'O administrador vê o conteúdo da empresa e a auditoria dos departamentos. O gestor não vê conteúdo privado ou restrito e só consulta a auditoria dos administradores. A conversa de um pedido de suporte só é visível para quem participa nele. Os memorandos só são visíveis para o autor e para quem ele convidou. Quem gere o servidor tem acesso técnico à base de dados e aos ficheiros.',
        'Durante quanto tempo' => 'Os registos de ações são guardados durante 1 ano. As contas desativadas mantêm-se para preservar o histórico.',
        'Os teus direitos' => 'Podes consultar os teus dados no teu perfil e pedir a sua correção. Para outros pedidos, fala com o administrador da tua empresa.',
    ] as $titulo => $texto)
    <h2 class="mt-5 font-bold text-slate-900">{{ $titulo }}</h2>
    <p class="mt-1">{{ $texto }}</p>
    @endforeach
    <p class="mt-6"><a class="font-semibold text-teal-700" href="{{ url('/') }}">Voltar</a></p>
</section>
@endsection
