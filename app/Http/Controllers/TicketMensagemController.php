<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Support\CicloTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketMensagemController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $dados = $request->validate(['conteudo' => ['required', 'string', 'max:20000']] + TicketController::REGRAS_ANEXOS);
        $utilizador = $request->user();

        DB::transaction(function () use ($request, $ticket, $utilizador, $dados) {
            $atual = Ticket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();
            $this->authorize('responder', $atual);

            $atual->mensagens()->create(['autor_id' => $utilizador->id, 'conteudo' => $dados['conteudo']]);
            $atual->guardarAnexos($request->file('anexos', []));

            // A resposta do autor resolve o que estava em falta.
            if ($atual->estado === 'pendente' && $atual->autor_id === $utilizador->id) {
                $atual->update(['estado' => CicloTicket::transitar('pendente', 'aberto')]);
            } else {
                $atual->touch();
            }
        });

        $destinatarios = $ticket->autor_id === $utilizador->id ? $ticket->quemTrata() : [$ticket->autor];
        $this->avisar($destinatarios, 'Nova resposta no pedido: '.$ticket->assunto, 'tickets.show', $ticket);

        return back()->with('status', 'Resposta enviada.');
    }
}
