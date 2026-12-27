<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipamento extends Model
{
    use SoftDeletes;

    protected $fillable = ['tipo_equipamento_id', 'departamento_id', 'todo_departamento', 'marca', 'modelo', 'numero_serie', 'endereco_ip', 'estado', 'data_aquisicao', 'fornecedor', 'garantia_ate', 'fatura_caminho'];

    protected function casts(): array { return ['todo_departamento' => 'boolean', 'data_aquisicao' => 'date', 'garantia_ate' => 'date']; }

    public function designacao(): string
    {
        return trim(implode(' ', array_filter([$this->tipo?->nome, $this->marca, $this->modelo, $this->numero_serie ? '('.$this->numero_serie.')' : null])));
    }

    /** Pessoas associadas, ou o departamento inteiro. */
    public function associados(): string
    {
        return $this->todo_departamento
            ? 'Todo o departamento ('.$this->departamento?->nome.')'
            : ($this->utilizadoresAtivos->map->identificacao()->join(', ') ?: '—');
    }

    /** Regista a reparação e deixa o equipamento nesse estado. */
    public function enviarParaReparacao(array $dados, Utilizador $por): Reparacao
    {
        if ($dados['local'] !== 'externo') {
            $dados['empresa'] = null;
        }
        $this->update(['estado' => 'em_reparacao']);

        return $this->reparacoes()->create(['registada_por' => $por->id] + $dados);
    }

    public function reparacoes() { return $this->hasMany(Reparacao::class)->latest('enviado_em')->latest('id'); }
    public function reparacaoAberta() { return $this->hasOne(Reparacao::class)->whereNull('concluida_em'); }
    public function tipo() { return $this->belongsTo(TipoEquipamento::class, 'tipo_equipamento_id'); }
    public function departamento() { return $this->belongsTo(Departamento::class)->withTrashed(); }
    public function utilizadores() { return $this->belongsToMany(Utilizador::class, 'equipamento_utilizador')->withPivot(['associado_por', 'associado_em', 'desassociado_em'])->withTimestamps(); }
    public function utilizadoresAtivos() { return $this->utilizadores()->wherePivotNull('desassociado_em'); }
    public function tickets() { return $this->belongsToMany(Ticket::class, 'ticket_equipamento')->withTimestamps(); }
    public function dispositivo() { return $this->hasOne(Dispositivo::class); }
}
