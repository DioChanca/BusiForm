<?php

namespace App\Policies;

use App\Models\PedidoPerfil;
use App\Models\Utilizador;

class PedidoPerfilPolicy
{
    public function view(Utilizador $utilizador, PedidoPerfil $pedido): bool
    {
        return $pedido->utilizador_id === $utilizador->id || $this->alcance($utilizador, $pedido);
    }

    public function decidir(Utilizador $utilizador, PedidoPerfil $pedido): bool
    {
        return $pedido->estado === 'pendente' && $pedido->utilizador_id !== $utilizador->id && $this->alcance($utilizador, $pedido);
    }

    /** O administrador decide todos os pedidos; o gestor decide os dos administradores, cujas contas gere. */
    private function alcance(Utilizador $utilizador, PedidoPerfil $pedido): bool
    {
        return $utilizador->perfil === 'administrador'
            || ($utilizador->perfil === 'gestor' && $pedido->utilizador?->perfil === 'administrador');
    }
}
