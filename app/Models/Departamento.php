<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departamento extends Model
{
    use SoftDeletes;

    protected $fillable = ['nome', 'descricao', 'ativo'];

    protected function casts(): array { return ['ativo' => 'boolean']; }

    public function utilizadores() { return $this->hasMany(Utilizador::class); }
    public function subsecoes() { return $this->hasMany(Subseccao::class); }
    public function equipamentos() { return $this->hasMany(Equipamento::class); }
    public function tickets() { return $this->hasMany(Ticket::class, 'departamento_destino_id'); }
}
