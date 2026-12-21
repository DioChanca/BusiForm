<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documento extends Model
{
    use SoftDeletes;
    protected $fillable = ['subsecao_id', 'departamento_id', 'autor_id', 'substitui_documento_id', 'titulo', 'descricao', 'classificacao', 'estado', 'disco', 'caminho', 'nome_original', 'mime_type', 'tamanho_bytes', 'sha256', 'estado_analise', 'publicado_em'];
    protected function casts(): array { return ['tamanho_bytes' => 'integer', 'publicado_em' => 'datetime']; }
    public function subsecao() { return $this->belongsTo(Subseccao::class, 'subsecao_id'); }
    public function departamento() { return $this->belongsTo(Departamento::class); }
    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id'); }
    public function substituido() { return $this->belongsTo(self::class, 'substitui_documento_id'); }
    public function autorizacoes() { return $this->morphMany(Autorizacao::class, 'autorizavel'); }
}
