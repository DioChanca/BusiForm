<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Politica extends Model
{
    use SoftDeletes;
    protected $fillable = ['departamento_id', 'autor_id', 'titulo', 'conteudo', 'caminho_documento', 'classificacao', 'estado', 'versao', 'publicada_em'];
    protected function casts(): array { return ['versao' => 'integer', 'publicada_em' => 'datetime']; }
    public function departamento() { return $this->belongsTo(Departamento::class); }
    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id'); }
    public function autorizacoes() { return $this->morphMany(Autorizacao::class, 'autorizavel'); }
}
