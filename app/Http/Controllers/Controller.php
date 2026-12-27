<?php

namespace App\Http\Controllers;

use App\Models\RegistoAuditoria;
use App\Models\Utilizador;
use App\Notifications\Aviso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Notification;

abstract class Controller
{
    use AuthorizesRequests, ValidatesRequests;

    protected const CLASSIFICACOES = ['publico', 'privado', 'restrito'];

    protected function auditar(string $acao, ?Model $alvo = null, array $contexto = []): void
    {
        RegistoAuditoria::registar(auth()->user(), $acao, $alvo, $contexto);
    }

    /** Avisa os destinatários, sem avisar quem fez a ação. */
    protected function avisar(iterable $destinatarios, string $titulo, string $rota, mixed $parametros = []): void
    {
        $destinatarios = collect($destinatarios)->filter()->unique('id')->reject(fn (Utilizador $u) => $u->id === auth()->id());

        Notification::send($destinatarios, new Aviso($titulo, route($rota, $parametros, false)));
    }
}
