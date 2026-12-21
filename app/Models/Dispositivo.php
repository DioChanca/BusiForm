<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispositivo extends Model
{
    protected $fillable = ['equipamento_id', 'identificador', 'endereco_ip', 'nome_dispositivo', 'estado', 'ultimo_acesso_em'];
    protected function casts(): array { return ['ultimo_acesso_em' => 'datetime']; }
    public function equipamento() { return $this->belongsTo(Equipamento::class); }
}
