<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Memorando extends Model
{
    use SoftDeletes;
    protected $fillable = ['autor_id', 'titulo', 'conteudo', 'classificacao', 'versao', 'fixado_em'];
    protected function casts(): array { return ['versao' => 'integer', 'fixado_em' => 'datetime']; }
    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id'); }
    public function participantes() { return $this->hasMany(ParticipanteMemorando::class); }
    public function ramos() { return $this->hasMany(RamoMemorando::class); }
}
