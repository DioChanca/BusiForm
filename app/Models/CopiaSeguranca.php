<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CopiaSeguranca extends Model
{
    protected $table = 'copias_seguranca';
    protected $fillable = ['criada_por', 'tipo', 'estado', 'caminho', 'tamanho_bytes', 'mensagem', 'iniciada_em', 'concluida_em'];
    protected function casts(): array { return ['tamanho_bytes' => 'integer', 'iniciada_em' => 'datetime', 'concluida_em' => 'datetime']; }
    public function criador() { return $this->belongsTo(Utilizador::class, 'criada_por'); }
}
