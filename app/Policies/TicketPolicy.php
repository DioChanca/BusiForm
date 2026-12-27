<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\Utilizador;

class TicketPolicy
{
    /** O gestor e o administrador acompanham o estado de todos os pedidos. */
    public function view(Utilizador $utilizador, Ticket $ticket): bool
    {
        return in_array($utilizador->perfil, ['gestor', 'administrador'], true) || $ticket->envolve($utilizador);
    }

    /** O assunto, a descrição, a conversa e os anexos são só para quem participa. */
    public function verConversa(Utilizador $utilizador, Ticket $ticket): bool
    {
        return $ticket->envolve($utilizador);
    }

    public function responder(Utilizador $utilizador, Ticket $ticket): bool
    {
        return $ticket->estado !== 'fechado' && $ticket->envolve($utilizador);
    }

    public function tratar(Utilizador $utilizador, Ticket $ticket): bool
    {
        return $ticket->tratavelPor($utilizador);
    }
}
