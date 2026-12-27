<?php

namespace App\Models\Concerns;

use App\Models\Utilizador;
use Illuminate\Database\Eloquent\Builder;

/** Regras de acesso por classificação: público, privado (departamento) e restrito (autorizados). */
trait Classificado
{
    public function scopeVisivelPara(Builder $consulta, Utilizador $utilizador): void
    {
        if ($utilizador->perfil === 'administrador') {
            return;
        }

        $consulta->where(function (Builder $q) use ($utilizador) {
            $q->where('classificacao', 'publico');

            // O gestor nunca vê conteúdo privado ou restrito.
            if ($utilizador->perfil === 'gestor') {
                return;
            }

            if ($utilizador->departamento_id) {
                $q->orWhere(function (Builder $q) use ($utilizador) {
                    $q->where('departamento_id', $utilizador->departamento_id);

                    if ($utilizador->perfil !== 'chefe_departamento') {
                        $q->where(fn (Builder $q) => $q->where('classificacao', 'privado')
                            ->orWhere(static::COLUNA_AUTOR, $utilizador->id));
                    }
                });
            }

            $q->orWhere(fn (Builder $q) => $q->where('classificacao', 'restrito')
                ->whereHas('autorizacoes', fn (Builder $q) => $q->queAbrange($utilizador)));
        });
    }

    public function acessivelPor(Utilizador $utilizador): bool
    {
        return static::query()->acessivelA($utilizador)->whereKey($this->getKey())->exists();
    }
}
