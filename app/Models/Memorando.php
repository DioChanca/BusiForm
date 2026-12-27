<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Memorando extends Model
{
    use SoftDeletes;

    protected $table = 'memorandos';
    protected $fillable = ['autor_id', 'titulo', 'conteudo', 'classificacao', 'versao', 'fixado_em'];
    protected $attributes = ['versao' => 1];

    protected function casts(): array { return ['versao' => 'integer', 'fixado_em' => 'datetime']; }

    /** Privado: só o autor. Restrito: o autor e as pessoas convidadas. Vale para todos os perfis. */
    public function scopeAcessivelA(Builder $consulta, Utilizador $utilizador): void
    {
        $consulta->where(fn (Builder $q) => $q->where('autor_id', $utilizador->id)
            ->orWhere(fn (Builder $q) => $q->where('classificacao', 'restrito')
                ->whereHas('participantes', fn (Builder $q) => $q->where('utilizador_id', $utilizador->id))));
    }

    /** Muda sempre que o texto, os participantes ou um ramo são alterados. */
    public function assinatura(): string
    {
        return md5(json_encode([
            $this->versao, $this->titulo, $this->classificacao, $this->fixado_em?->timestamp,
            $this->participantes()->orderBy('id')->pluck('id'),
            $this->ramos()->orderBy('id')->pluck('versao', 'id'),
        ]));
    }

    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id')->withTrashed(); }
    public function participantes() { return $this->hasMany(ParticipanteMemorando::class); }
    public function ramos() { return $this->hasMany(RamoMemorando::class); }
}
