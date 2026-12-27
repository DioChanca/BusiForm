<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PDOException;

class Configuracao extends Model
{
    public const SITE = ['nome' => 'BusiForm', 'cor' => null, 'logotipo' => null, 'icone' => null, 'exigir_dispositivo' => false];

    protected $table = 'configuracoes';
    protected $fillable = ['chave', 'valor'];

    protected function casts(): array { return ['valor' => 'array']; }

    public static function site(): array
    {
        try {
            return array_merge(self::SITE, static::where('chave', 'site')->first()?->valor ?? []);
        } catch (PDOException) {
            // Antes da instalação ainda não existe base de dados.
            return self::SITE;
        }
    }
}
