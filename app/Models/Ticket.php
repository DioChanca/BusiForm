<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use SoftDeletes;
    protected $fillable = ['numero', 'autor_id', 'departamento_destino_id', 'destinatario_id', 'responsavel_id', 'equipamento_id', 'assunto', 'descricao', 'estado', 'urgencia', 'prazo_em', 'fechado_em'];
    protected function casts(): array { return ['prazo_em' => 'datetime', 'fechado_em' => 'datetime']; }
    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id'); }
    public function departamentoDestino() { return $this->belongsTo(Departamento::class, 'departamento_destino_id'); }
    public function destinatario() { return $this->belongsTo(Utilizador::class, 'destinatario_id'); }
    public function responsavel() { return $this->belongsTo(Utilizador::class, 'responsavel_id'); }
    public function equipamento() { return $this->belongsTo(Equipamento::class); }
    public function mensagens() { return $this->hasMany(TicketMensagem::class)->oldest(); }
}
