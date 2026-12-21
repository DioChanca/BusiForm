<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autorizacao extends Model
{
    protected $fillable = ['utilizador_id', 'departamento_id', 'concedida_por', 'expira_em'];
    protected function casts(): array { return ['expira_em' => 'datetime']; }
    public function autorizavel() { return $this->morphTo(); }
    public function utilizador() { return $this->belongsTo(Utilizador::class); }
    public function departamento() { return $this->belongsTo(Departamento::class); }
    public function concedidaPor() { return $this->belongsTo(Utilizador::class, 'concedida_por'); }
}
