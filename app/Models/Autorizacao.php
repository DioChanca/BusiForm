<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Autorizacao extends Model
{
    protected $table = 'autorizacoes';
    protected $fillable = ['utilizador_id', 'departamento_id', 'funcao', 'concedida_por'];

    /** As autorizações que abrangem esta pessoa: em nome próprio, pelo departamento ou pela função. */
    public function scopeQueAbrange(Builder $consulta, Utilizador $utilizador): void
    {
        $funcao = collect(Utilizador::FUNCOES)->search(fn ($perfis) => in_array($utilizador->perfil, $perfis, true)) ?: null;

        $consulta->where(function (Builder $q) use ($utilizador, $funcao) {
            $q->where('utilizador_id', $utilizador->id);

            if ($utilizador->departamento_id) {
                $q->orWhere(fn (Builder $q) => $q->where('departamento_id', $utilizador->departamento_id)
                    ->where(fn (Builder $q) => $q->whereNull('funcao')->orWhere('funcao', $funcao)));
            }

            if ($funcao) {
                $q->orWhere(fn (Builder $q) => $q->whereNull('utilizador_id')->whereNull('departamento_id')->where('funcao', $funcao));
            }
        });
    }

    public function descricao(): string
    {
        if ($this->utilizador_id) {
            return (string) $this->utilizador?->identificacao();
        }

        $onde = $this->departamento_id ? (string) $this->departamento?->nome : 'Todos os departamentos';

        return $onde.match ($this->funcao) {
            'chefe' => ': só chefes',
            'colaborador' => ': só colaboradores',
            default => ': chefe e colaboradores',
        };
    }

    public function autorizavel() { return $this->morphTo(); }
    public function utilizador() { return $this->belongsTo(Utilizador::class)->withTrashed(); }
    public function departamento() { return $this->belongsTo(Departamento::class)->withTrashed(); }
    public function concedidaPor() { return $this->belongsTo(Utilizador::class, 'concedida_por')->withTrashed(); }
}
