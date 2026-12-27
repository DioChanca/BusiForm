<?php

namespace App\Policies;

use App\Models\Documento;
use App\Models\Utilizador;

class DocumentoPolicy
{
    public function view(Utilizador $utilizador, Documento $documento): bool
    {
        return $documento->acessivelPor($utilizador);
    }

    public function create(Utilizador $utilizador): bool
    {
        return $utilizador->perfil === 'administrador'
            || (in_array($utilizador->perfil, ['departamento', 'chefe_departamento'], true) && $utilizador->departamento_id);
    }

    /** O arquivo serve só para consulta. */
    public function update(Utilizador $utilizador, Documento $documento): bool
    {
        return ! $documento->arquivado_em
            && $this->create($utilizador)
            && ($utilizador->perfil === 'administrador' || $documento->departamento_id === $utilizador->departamento_id)
            && $documento->acessivelPor($utilizador);
    }

    public function autorizar(Utilizador $utilizador, Documento $documento): bool
    {
        return $this->update($utilizador, $documento);
    }
}
