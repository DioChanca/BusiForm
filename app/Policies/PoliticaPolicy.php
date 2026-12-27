<?php

namespace App\Policies;

use App\Models\Politica;
use App\Models\Utilizador;

class PoliticaPolicy
{
    public function view(Utilizador $utilizador, Politica $politica): bool
    {
        return $politica->acessivelPor($utilizador);
    }

    /** O administrador escreve as da empresa; o chefe, as do seu departamento. */
    public function create(Utilizador $utilizador): bool
    {
        return $utilizador->perfil === 'administrador'
            || ($utilizador->perfil === 'chefe_departamento' && $utilizador->departamento_id !== null);
    }

    public function update(Utilizador $utilizador, Politica $politica): bool
    {
        return $this->create($utilizador) && $politica->departamento_id === $this->ambitoDe($utilizador);
    }

    public function autorizar(Utilizador $utilizador, Politica $politica): bool
    {
        return $this->update($utilizador, $politica);
    }

    private function ambitoDe(Utilizador $utilizador): ?int
    {
        return $utilizador->perfil === 'administrador' ? null : $utilizador->departamento_id;
    }
}
