<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Utilizador extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'utilizadores';

    protected $fillable = [
        'departamento_id', 'nome', 'nome_utilizador', 'email', 'telefone', 'foto_path',
        'perfil', 'password', 'alterar_password', 'password_temporaria_expira_em',
        'tentativas_login', 'bloqueado_ate', 'two_factor_secret', 'two_factor_recovery_codes',
    ];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'alterar_password' => 'boolean',
            'password_temporaria_expira_em' => 'datetime',
            'tentativas_login' => 'integer',
            'bloqueado_ate' => 'datetime',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
        ];
    }

    protected static function booted(): void
    {
        // Os administradores pertencem sempre à Administração.
        static::saving(function (self $utilizador) {
            if ($utilizador->perfil === 'administrador') {
                $utilizador->departamento_id = Departamento::administracao()->id;
            }
        });
    }

    /** O chefe dirige o seu departamento; o administrador, a Administração. */
    public function dirige(?int $departamento): bool
    {
        return $departamento !== null && $this->departamento_id === $departamento
            && in_array($this->perfil, ['chefe_departamento', 'administrador'], true);
    }

    /** Perfis de cada função usada nas restrições. */
    public const FUNCOES = [
        'chefe' => ['chefe_departamento'],
        'colaborador' => ['departamento', 'consultor'],
    ];

    /** Chefe ou colaborador; a administração e o gestor mantêm o nome do perfil. */
    public function funcao(): string
    {
        return match ($this->perfil) {
            'chefe_departamento' => 'Chefe',
            'departamento', 'consultor' => 'Colaborador',
            default => ucfirst((string) $this->perfil),
        };
    }

    /** "Ana Silva (Recursos Humanos, Chefe)" */
    public function identificacao(): string
    {
        return $this->nome.' ('.implode(', ', array_filter([$this->departamento?->nome, $this->funcao()])).')';
    }

    /** Opções para escolher pessoas num formulário. */
    public static function opcoes(\Illuminate\Database\Eloquent\Builder $consulta): \Illuminate\Support\Collection
    {
        return $consulta->with('departamento')->orderBy('nome')->get()->mapWithKeys(fn (self $u) => [$u->id => $u->identificacao()]);
    }

    public function departamento() { return $this->belongsTo(Departamento::class); }
    public function pedidosPerfil() { return $this->hasMany(PedidoPerfil::class); }
    public function documentos() { return $this->hasMany(Documento::class, 'autor_id'); }
    public function ticketsCriados() { return $this->hasMany(Ticket::class, 'autor_id'); }
    public function ticketsAtribuidos() { return $this->hasMany(Ticket::class, 'responsavel_id'); }
    public function ticketsRecebidos() { return $this->belongsToMany(Ticket::class, 'ticket_destinatarios')->withTimestamps(); }
    public function autorizacoesConcedidas() { return $this->hasMany(Autorizacao::class, 'concedida_por'); }
    public function autorizacoesRecebidas() { return $this->hasMany(Autorizacao::class); }
    public function pedidosPerfilComoAprovador() { return $this->hasMany(PedidoPerfil::class, 'aprovador_id'); }
    public function registosAuditoria() { return $this->hasMany(RegistoAuditoria::class, 'ator_id'); }
    public function memorandos() { return $this->hasMany(Memorando::class, 'autor_id'); }
    /** Equipamentos associados à pessoa ou a todo o seu departamento. */
    public function equipamentosAtivos(): \Illuminate\Database\Eloquent\Builder
    {
        return Equipamento::where(fn ($q) => $q
            ->whereHas('utilizadoresAtivos', fn ($u) => $u->whereKey($this->id))
            ->when($this->departamento_id, fn ($q, $id) => $q->orWhere(fn ($d) => $d->where('todo_departamento', true)->where('departamento_id', $id))));
    }
    public function equipamentos() { return $this->belongsToMany(Equipamento::class, 'equipamento_utilizador')->withPivot(['associado_por', 'associado_em', 'desassociado_em'])->withTimestamps(); }
}
