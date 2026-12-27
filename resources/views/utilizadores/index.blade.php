@extends('layouts.app')

@section('title', 'Utilizadores')

@section('content')
<h1 class="font-display text-2xl font-extrabold text-slate-950">Utilizadores</h1>
@if (session('temporaria'))<p class="my-4 rounded-xl bg-amber-50 p-3 text-sm font-semibold text-amber-900">{{ session('temporaria') }}</p>@endif
<a href="{{ route('utilizadores.create') }}" class="my-4 inline-block rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white">Novo utilizador</a>
<div class="overflow-x-auto"><table class="w-full text-left text-sm">
@foreach ($utilizadores as $u)
<tr class="border-t border-slate-200">
    <td class="py-3">{{ $u->nome }}<br><span class="text-slate-500">{{ $u->nome_utilizador }} · {{ ucfirst(str_replace('_', ' de ', $u->perfil)) }} {{ $u->departamento?->nome }} {{ $u->trashed() ? '· desativada' : '' }}</span></td>
    <td class="flex justify-end gap-3 py-3">
    @if (in_array($u->perfil, $geridos))
        @if ($u->trashed())
            <form method="POST" action="{{ route('utilizadores.reativar', $u->id) }}">@csrf @method('PATCH')<button>Reativar</button></form>
        @else
            <a href="{{ route('utilizadores.edit', $u) }}">Editar</a>
            <form method="POST" action="{{ route('utilizadores.destroy', $u) }}">@csrf @method('DELETE')<button class="text-rose-700">Desativar</button></form>
        @endif
    @endif
    @if (! $u->trashed() && $u->perfil !== 'gestor')
        <form method="POST" action="{{ route('utilizadores.password', $u) }}">@csrf @method('PATCH')<button>Redefinir palavra-passe</button></form>
    @endif
    </td>
</tr>
@endforeach
</table></div>
{{ $utilizadores->links() }}
@endsection
