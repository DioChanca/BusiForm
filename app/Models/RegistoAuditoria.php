<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RegistoAuditoria extends Model
{
    public const ACOES = [
        'sessao.iniciada' => 'Início de sessão',
        'documento.publicado' => 'Documento publicado',
        'documento.alterado' => 'Documento alterado',
        'documento.substituido' => 'Documento substituído',
        'documento.arquivado' => 'Documento arquivado',
        'documento.consultado' => 'Documento restrito consultado',
        'autorizacao.concedida' => 'Autorização concedida',
        'autorizacao.retirada' => 'Autorização retirada',
        'subsecao.criada' => 'Subsecção criada',
        'subsecao.alterada' => 'Subsecção alterada',
        'subsecao.arquivada' => 'Subsecção arquivada',
        'politica.criada' => 'Política criada',
        'politica.alterada' => 'Política alterada',
        'politica.arquivada' => 'Política arquivada',
        'ticket.transferido' => 'Pedido transferido',
        'ticket.fechado' => 'Pedido fechado',
        'perfil.pedido' => 'Alteração de perfil pedida',
        'perfil.aprovado' => 'Alteração de perfil aprovada',
        'perfil.recusado' => 'Alteração de perfil recusada',
        'utilizador.criado' => 'Conta criada',
        'utilizador.alterado' => 'Conta alterada',
        'utilizador.desativado' => 'Conta desativada',
        'utilizador.reativado' => 'Conta reativada',
        'utilizador.password' => 'Palavra-passe redefinida',
        'departamento.criado' => 'Departamento criado',
        'departamento.alterado' => 'Departamento alterado',
        'departamento.arquivado' => 'Departamento arquivado',
        'relatorio.exportado' => 'Relatório exportado',
    ];

    protected $table = 'registos_auditoria';
    public $timestamps = false;
    protected $fillable = ['ator_id', 'acao', 'alvo_type', 'alvo_id', 'endereco_ip', 'contexto', 'created_at'];

    protected function casts(): array
    {
        return ['contexto' => 'array', 'created_at' => 'datetime'];
    }

    /** Tudo é registado, exceto as ações do gestor. Nunca guardar palavras-passe nem conteúdos. */
    public static function registar(?Utilizador $ator, string $acao, ?Model $alvo = null, array $contexto = []): void
    {
        if ($ator?->perfil === 'gestor') {
            return;
        }

        static::create([
            'ator_id' => $ator?->id,
            'acao' => $acao,
            'alvo_type' => $alvo?->getMorphClass(),
            'alvo_id' => $alvo?->getKey(),
            'endereco_ip' => request()->ip(),
            'contexto' => $contexto + ['navegador' => Str::limit((string) request()->userAgent(), 250, '')],
            'created_at' => now(),
        ]);
    }

    /** O gestor audita os administradores; o administrador audita os departamentos. */
    public function scopeAuditavelPor(Builder $consulta, Utilizador $utilizador): void
    {
        $perfis = match ($utilizador->perfil) {
            'gestor' => ['administrador'],
            'administrador' => ['chefe_departamento', 'departamento', 'consultor'],
            default => [],
        };

        $consulta->whereHas('ator', fn (Builder $q) => $q->whereIn('perfil', $perfis));
    }

    public function descricao(): string { return self::ACOES[$this->acao] ?? $this->acao; }

    public function ator() { return $this->belongsTo(Utilizador::class, 'ator_id')->withTrashed(); }
    public function alvo() { return $this->morphTo(); }
}
