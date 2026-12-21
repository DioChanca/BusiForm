<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketMensagem extends Model
{
    protected $table = 'ticket_mensagens';
    protected $fillable = ['ticket_id', 'autor_id', 'conteudo'];
    public function ticket() { return $this->belongsTo(Ticket::class); }
    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id'); }
    public function anexos() { return $this->hasMany(Anexo::class, 'ticket_mensagem_id'); }
}
