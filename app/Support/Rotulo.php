<?php

namespace App\Support;

/** Texto apresentado para os valores guardados na base de dados. */
final class Rotulo
{
    private const TEXTOS = [
        'publico' => 'Público',
        'em_reparacao' => 'Em reparação',
        'informatica' => 'No departamento de Informática',
        'externo' => 'Fora da empresa (externo)',
        'armazem' => 'Em armazém',
        'chefe_departamento' => 'Chefe de departamento',
        'concluida' => 'Concluída',
        'automatica' => 'Automática',
        'dentro_do_prazo' => 'Dentro do prazo',
    ];

    public static function de(?string $valor): string
    {
        return self::TEXTOS[$valor] ?? ucfirst(str_replace('_', ' ', (string) $valor));
    }

    public static function lista(array $valores): array
    {
        return array_combine($valores, array_map(self::de(...), $valores));
    }
}
