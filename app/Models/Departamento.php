<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departamento extends Model
{
    use SoftDeletes;

    protected $table = 'departamentos';
    protected $fillable = ['nome', 'descricao'];

    protected function casts(): array { return ['administracao' => 'boolean']; }

    /** Departamento dos administradores. O nome pode mudar; a marca é que o identifica. */
    public static function administracao(): self
    {
        $departamento = static::where('administracao', true)->first()
            ?? static::where('nome', 'Administração')->first()
            ?? new static(['nome' => 'Administração']);

        if (! $departamento->administracao) {
            $departamento->forceFill(['administracao' => true])->save();
        }

        return $departamento;
    }

    public function utilizadores() { return $this->hasMany(Utilizador::class); }
    public function subsecoes() { return $this->hasMany(Subsecao::class); }
    public function tickets() { return $this->hasMany(Ticket::class, 'departamento_destino_id'); }
    public function equipamentos() { return $this->hasMany(Equipamento::class); }
    public function politicas() { return $this->hasMany(Politica::class); }
}
