<?php

namespace App\Policies;

use App\Models\Subsecao;
use App\Models\Utilizador;

class SubsecaoPolicy
{
    public function view(Utilizador $utilizador, Subsecao $subsecao): bool
    {
        return $subsecao->acessivelPor($utilizador);
    }

    /** Quem dirige o departamento altera tudo; o perfil departamento só altera o conteúdo (ver SubsecaoController). */
    public function update(Utilizador $utilizador, Subsecao $subsecao): bool
    {
        return ($utilizador->dirige($subsecao->departamento_id)
                || ($utilizador->perfil === 'departamento' && $subsecao->departamento_id === $utilizador->departamento_id))
            && $subsecao->acessivelPor($utilizador);
    }

    public function autorizar(Utilizador $utilizador, Subsecao $subsecao): bool
    {
        return $utilizador->dirige($subsecao->departamento_id);
    }
}
