<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RamoMemorando extends Model
{
    protected $table = 'ramos_memorando';
    protected $fillable = ['memorando_id', 'participante_id', 'conteudo', 'versao'];
    protected function casts(): array { return ['versao' => 'integer']; }
    public function memorando() { return $this->belongsTo(Memorando::class); }
    public function participante() { return $this->belongsTo(ParticipanteMemorando::class, 'participante_id'); }
}
