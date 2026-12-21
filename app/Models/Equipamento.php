<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipamento extends Model
{
    use SoftDeletes;
    protected $fillable = ['tipo_equipamento_id', 'departamento_id', 'marca', 'modelo', 'numero_serie', 'endereco_ip', 'estado', 'localizacao', 'data_aquisicao', 'fornecedor', 'garantia_ate', 'fatura_caminho'];
    protected function casts(): array { return ['data_aquisicao' => 'date', 'garantia_ate' => 'date']; }
    public function tipo() { return $this->belongsTo(TipoEquipamento::class, 'tipo_equipamento_id'); }
    public function departamento() { return $this->belongsTo(Departamento::class); }
    public function utilizadores() { return $this->belongsToMany(Utilizador::class)->withPivot(['associado_por', 'associado_em', 'desassociado_em'])->withTimestamps(); }
    public function tickets() { return $this->hasMany(Ticket::class); }
    public function dispositivo() { return $this->hasOne(Dispositivo::class); }
}
