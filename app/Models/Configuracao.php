<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracao extends Model
{
    protected $fillable = ['chave', 'valor'];
    protected function casts(): array { return ['valor' => 'array']; }
}
