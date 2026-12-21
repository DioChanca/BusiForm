<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoEquipamento extends Model
{
    protected $table = 'tipos_equipamento';
    protected $fillable = ['nome', 'modo_associacao', 'ativo'];
    protected function casts(): array { return ['ativo' => 'boolean']; }
    public function equipamentos() { return $this->hasMany(Equipamento::class); }
}
