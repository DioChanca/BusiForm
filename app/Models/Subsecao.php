<?php

namespace App\Models;

use App\Models\Concerns\Classificado;
use App\Support\TextoRico;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\HtmlString;

class Subsecao extends Model
{
    use Classificado, SoftDeletes;

    public const COLUNA_AUTOR = 'criado_por';

    protected $table = 'subsecoes';
    protected $fillable = ['departamento_id', 'subsecao_pai_id', 'criado_por', 'nome', 'slug', 'conteudo', 'classificacao', 'ordem'];

    /** Uma subsecção só é acessível se todas as que estão acima dela também o forem. */
    public static function idsAcessiveis(Utilizador $utilizador): array
    {
        $pedido = request();

        // Só ao abrir páginas (GET): nos pedidos que alteram dados, o acesso é sempre recalculado.
        if (! $pedido->isMethod('GET') || ! $pedido->route()) {
            return static::calcularIdsAcessiveis($utilizador);
        }

        $chave = 'subsecoes_acessiveis_'.$utilizador->id;

        if (! $pedido->attributes->has($chave)) {
            $pedido->attributes->set($chave, static::calcularIdsAcessiveis($utilizador));
        }

        return $pedido->attributes->get($chave);
    }

    private static function calcularIdsAcessiveis(Utilizador $utilizador): array
    {
        $pais = static::withTrashed()->pluck('subsecao_pai_id', 'id')->all();
        $visiveis = array_flip(static::withTrashed()->visivelPara($utilizador)->pluck('id')->all());

        return array_values(array_filter(array_keys($pais), function ($id) use ($pais, $visiveis) {
            $vistos = [];

            while ($id !== null && ! isset($vistos[$id])) {
                if (! isset($visiveis[$id])) {
                    return false;
                }
                $vistos[$id] = true;
                $id = $pais[$id] ?? null;
            }

            return true;
        }));
    }

    public function scopeAcessivelA(Builder $consulta, Utilizador $utilizador): void
    {
        $consulta->whereIn('id', static::idsAcessiveis($utilizador));
    }

    /** Ids desta subsecção e de todas as que estão abaixo dela. */
    public function idsDescendentes(): array
    {
        $ids = [$this->id];
        $nivel = $ids;

        while ($nivel = static::whereIn('subsecao_pai_id', $nivel)->whereNotIn('id', $ids)->pluck('id')->all()) {
            $ids = array_merge($ids, $nivel);
        }

        return $ids;
    }

    /** Texto pronto a apresentar, já limpo. */
    public function conteudoHtml(): HtmlString { return new HtmlString(TextoRico::mostrar($this->conteudo, $this->id)); }

    public function pastaImagens(): string { return 'subsecoes/'.$this->id; }

    public function departamento() { return $this->belongsTo(Departamento::class)->withTrashed(); }
    public function pai() { return $this->belongsTo(self::class, 'subsecao_pai_id'); }
    public function filhas() { return $this->hasMany(self::class, 'subsecao_pai_id')->orderBy('ordem')->orderBy('nome'); }
    public function documentos() { return $this->hasMany(Documento::class, 'subsecao_id'); }
    public function autorizacoes() { return $this->morphMany(Autorizacao::class, 'autorizavel'); }
    public function autor() { return $this->belongsTo(Utilizador::class, 'criado_por')->withTrashed(); }
}
