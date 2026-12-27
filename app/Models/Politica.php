<?php

namespace App\Models;

use App\Models\Concerns\Classificado;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Sem departamento é uma política da empresa. A classificação decide quem a lê. */
class Politica extends Model
{
    use Classificado, SoftDeletes;

    public const COLUNA_AUTOR = 'autor_id';

    /** Perfis que leem políticas: todos menos o gestor. */
    public const LEITORES = ['administrador', 'chefe_departamento', 'departamento', 'consultor'];

    protected $table = 'politicas';
    protected $fillable = ['departamento_id', 'autor_id', 'titulo', 'conteudo', 'caminho_documento', 'classificacao', 'estado', 'versao', 'publicada_em'];

    protected function casts(): array { return ['versao' => 'integer', 'publicada_em' => 'datetime']; }

    /**
     * Público: todos; privado: o departamento (ou só a administração, se for da empresa); restrito: os autorizados.
     * Rascunhos antigos continuam visíveis só para a chefia, até serem guardados de novo.
     */
    public function scopeAcessivelA(Builder $consulta, Utilizador $utilizador): void
    {
        if (! in_array($utilizador->perfil, self::LEITORES, true)) {
            $consulta->whereRaw('1 = 0');

            return;
        }

        $consulta->visivelPara($utilizador);

        if ($utilizador->perfil !== 'administrador') {
            $consulta->where(function (Builder $q) use ($utilizador) {
                $q->where('estado', 'publicada');

                if ($utilizador->perfil === 'chefe_departamento' && $utilizador->departamento_id) {
                    $q->orWhere('departamento_id', $utilizador->departamento_id);
                }
            });
        }
    }

    /** As políticas de um departamento e as restritas a que ele tem acesso. */
    public function scopeDoDepartamento(Builder $consulta, Departamento $departamento): void
    {
        $consulta->where(fn (Builder $q) => $q->where('departamento_id', $departamento->id)
            ->orWhere(fn (Builder $q) => $q->where('classificacao', 'restrito')
                ->whereHas('autorizacoes', fn (Builder $q) => $q->where('departamento_id', $departamento->id)
                    ->orWhere(fn (Builder $q) => $q->whereNull('departamento_id')->whereNotNull('funcao')))));
    }

    public function origem(): string { return $this->departamento_id ? (string) $this->departamento?->nome : 'Empresa'; }

    public function departamento() { return $this->belongsTo(Departamento::class)->withTrashed(); }
    public function autorizacoes() { return $this->morphMany(Autorizacao::class, 'autorizavel'); }
    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id')->withTrashed(); }
}
