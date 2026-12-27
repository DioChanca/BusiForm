<?php

namespace App\Models;

use App\Models\Concerns\Classificado;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use Classificado;

    public const COLUNA_AUTOR = 'autor_id';

    protected $table = 'documentos';
    protected $fillable = ['subsecao_id', 'departamento_id', 'autor_id', 'substitui_documento_id', 'titulo', 'descricao', 'classificacao', 'arquivado_em', 'disco', 'caminho', 'nome_original', 'mime_type', 'tamanho_bytes', 'sha256', 'estado_analise', 'publicado_em'];

    protected function casts(): array { return ['tamanho_bytes' => 'integer', 'arquivado_em' => 'datetime', 'publicado_em' => 'datetime']; }

    /** O documento herda as restrições da subsecção onde está e das subsecções acima dela. */
    public function scopeAcessivelA(Builder $consulta, Utilizador $utilizador): void
    {
        $consulta->visivelPara($utilizador);

        if ($utilizador->perfil === 'administrador') {
            return;
        }

        $consulta->where(fn (Builder $q) => $q->whereNull('subsecao_id')
            ->orWhereIn('subsecao_id', Subsecao::idsAcessiveis($utilizador)));

        // O arquivo só é consultado pelo próprio departamento.
        $consulta->where(function (Builder $q) use ($utilizador) {
            $q->whereNull('arquivado_em');

            if ($utilizador->departamento_id && in_array($utilizador->perfil, ['departamento', 'chefe_departamento'], true)) {
                $q->orWhere('departamento_id', $utilizador->departamento_id);
            }
        });
    }

    public function subsecao() { return $this->belongsTo(Subsecao::class, 'subsecao_id')->withTrashed(); }
    public function departamento() { return $this->belongsTo(Departamento::class)->withTrashed(); }
    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id')->withTrashed(); }
    public function substituido() { return $this->belongsTo(self::class, 'substitui_documento_id'); }
    public function substituicoes() { return $this->hasMany(self::class, 'substitui_documento_id'); }
    public function autorizacoes() { return $this->morphMany(Autorizacao::class, 'autorizavel'); }
}
