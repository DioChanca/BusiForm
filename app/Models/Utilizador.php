<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Utilizador extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'utilizadores';

    protected $fillable = [
        'departamento_id', 'nome', 'nome_utilizador', 'email', 'telefone', 'foto_path',
        'perfil', 'password', 'ativo', 'alterar_password', 'password_temporaria_expira_em',
        'email_verified_at', 'two_factor_secret', 'two_factor_recovery_codes',
    ];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'ativo' => 'boolean',
            'alterar_password' => 'boolean',
            'password_temporaria_expira_em' => 'datetime',
            'email_verified_at' => 'datetime',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
        ];
    }

    public function departamento() { return $this->belongsTo(Departamento::class); }
    public function pedidosPerfil() { return $this->hasMany(PedidoPerfil::class); }
    public function documentos() { return $this->hasMany(Documento::class, 'autor_id'); }
    public function ticketsCriados() { return $this->hasMany(Ticket::class, 'autor_id'); }
    public function ticketsAtribuidos() { return $this->hasMany(Ticket::class, 'responsavel_id'); }
    public function equipamentos() { return $this->belongsToMany(Equipamento::class)->withPivot(['associado_por', 'associado_em', 'desassociado_em'])->withTimestamps(); }
    public function memorandos() { return $this->hasMany(Memorando::class, 'autor_id'); }
}
