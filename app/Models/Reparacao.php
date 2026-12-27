<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class Reparacao extends Model
{
    public const LOCAIS = ['informatica', 'externo'];

    protected $table = 'reparacoes';
    protected $fillable = ['equipamento_id', 'registada_por', 'local', 'empresa', 'avaria', 'enviado_em', 'previsto_em', 'concluida_em', 'resultado'];

    protected function casts(): array { return ['enviado_em' => 'date', 'previsto_em' => 'date', 'concluida_em' => 'date']; }

    public static function regras(): array
    {
        return [
            'local' => ['required', Rule::in(self::LOCAIS)],
            'empresa' => ['nullable', 'required_if:local,externo', 'string', 'max:255'],
            'avaria' => ['required', 'string', 'max:5000'],
            'enviado_em' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.now('Europe/Lisbon')->toDateString()],
            'previsto_em' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:enviado_em'],
        ];
    }

    /** Onde está o equipamento, com o nome da empresa quando é fora. */
    public function onde(): string
    {
        return $this->local === 'externo' ? 'Externo: '.$this->empresa : 'Departamento de Informática';
    }

    public function equipamento() { return $this->belongsTo(Equipamento::class); }
}
