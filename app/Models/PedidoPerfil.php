<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoPerfil extends Model
{
    protected $table = 'pedidos_perfil';
    protected $fillable = ['utilizador_id', 'aprovador_id', 'valores_propostos', 'estado', 'observacao', 'decidido_em'];
    protected function casts(): array { return ['valores_propostos' => 'array', 'decidido_em' => 'datetime']; }
    public function utilizador() { return $this->belongsTo(Utilizador::class); }
    public function aprovador() { return $this->belongsTo(Utilizador::class, 'aprovador_id'); }
}
