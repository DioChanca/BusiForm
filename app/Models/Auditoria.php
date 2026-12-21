<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    protected $table = 'registos_auditoria';
    public $timestamps = false;
    protected $fillable = ['ator_id', 'acao', 'alvo_type', 'alvo_id', 'endereco_ip', 'user_agent', 'contexto', 'created_at'];
    protected function casts(): array { return ['contexto' => 'array', 'created_at' => 'datetime']; }
    public function ator() { return $this->belongsTo(Utilizador::class, 'ator_id'); }
    public function alvo() { return $this->morphTo(); }
}
