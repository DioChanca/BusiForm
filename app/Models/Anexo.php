<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anexo extends Model
{
    protected $fillable = ['ticket_mensagem_id', 'disco', 'caminho', 'nome_original', 'mime_type', 'tamanho_bytes', 'sha256', 'estado_analise'];
    protected function casts(): array { return ['tamanho_bytes' => 'integer']; }
    public function mensagem() { return $this->belongsTo(TicketMensagem::class, 'ticket_mensagem_id'); }
}
