<?php

namespace App\Policies;

use App\Models\Memorando;
use App\Models\Utilizador;

class MemorandoPolicy
{
    public function view(Utilizador $utilizador, Memorando $memorando): bool
    {
        return Memorando::acessivelA($utilizador)->whereKey($memorando->id)->exists();
    }

    /** Só o autor altera o texto, e só até fixar a versão final. */
    public function update(Utilizador $utilizador, Memorando $memorando): bool
    {
        return $memorando->autor_id === $utilizador->id && ! $memorando->fixado_em;
    }

    public function delete(Utilizador $utilizador, Memorando $memorando): bool
    {
        return $memorando->autor_id === $utilizador->id;
    }

    public function sugerir(Utilizador $utilizador, Memorando $memorando): bool
    {
        return $memorando->autor_id !== $utilizador->id && ! $memorando->fixado_em && $this->view($utilizador, $memorando);
    }
}
