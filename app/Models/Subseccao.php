<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subseccao extends Model
{
    use SoftDeletes;

    protected $table = 'subsecoes';
    protected $fillable = ['departamento_id', 'subsecao_pai_id', 'criado_por', 'nome', 'slug', 'conteudo', 'classificacao', 'ordem', 'ativo'];
    protected function casts(): array { return ['ativo' => 'boolean']; }
    public function departamento() { return $this->belongsTo(Departamento::class); }
    public function pai() { return $this->belongsTo(self::class, 'subsecao_pai_id'); }
    public function filhas() { return $this->hasMany(self::class, 'subsecao_pai_id')->orderBy('ordem'); }
    public function documentos() { return $this->hasMany(Documento::class, 'subsecao_id'); }
    public function autor() { return $this->belongsTo(Utilizador::class, 'criado_por'); }
}
