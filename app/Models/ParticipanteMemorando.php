<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParticipanteMemorando extends Model
{
    protected $table = 'participantes_memorando';
    protected $fillable = ['memorando_id', 'utilizador_id', 'convidado_por', 'aceite_em'];

    protected function casts(): array { return ['aceite_em' => 'datetime']; }

    public function memorando() { return $this->belongsTo(Memorando::class); }
    public function utilizador() { return $this->belongsTo(Utilizador::class)->withTrashed(); }
    public function ramo() { return $this->hasOne(RamoMemorando::class, 'participante_id'); }
}
