<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Dispositivo extends Model
{
    protected $fillable = ['equipamento_id', 'identificador', 'endereco_ip', 'nome_dispositivo', 'estado', 'ultimo_acesso_em'];

    protected function casts(): array { return ['ultimo_acesso_em' => 'datetime']; }

    /** Os pedidos feitos no próprio servidor são sempre aceites. */
    public static function permite(Request $request, Utilizador $utilizador): bool
    {
        $ip = $request->ip();

        if (in_array($ip, array_filter(['127.0.0.1', '::1', $request->server('SERVER_ADDR')]), true)) {
            return true;
        }

        $dispositivo = static::where('endereco_ip', $ip)->where('estado', 'aprovado')->first();

        return $dispositivo?->equipamento_id && $utilizador->equipamentosAtivos()->whereKey($dispositivo->equipamento_id)->exists();
    }

    public function equipamento() { return $this->belongsTo(Equipamento::class); }
}
