<?php

namespace App\Support;

use DateTimeInterface;
use DomainException;

final class CicloTicket
{
    public static function transitar(string $atual, string $destino): string
    {
        $transicoes = [
            'aberto' => ['pendente', 'fechado'],
            'pendente' => ['aberto', 'fechado'],
            'fechado' => [],
        ];

        if (! in_array($destino, $transicoes[$atual] ?? [], true)) {
            throw new DomainException("Transição inválida de {$atual} para {$destino}.");
        }

        return $destino;
    }

    public static function situacaoPrazo(?DateTimeInterface $prazo, DateTimeInterface $agora, ?DateTimeInterface $fecho = null): string
    {
        if ($prazo === null) {
            return 'sem_prazo';
        }

        if ($fecho !== null) {
            return $fecho > $prazo ? 'fechado_fora_do_prazo' : 'fechado_no_prazo';
        }

        return $agora > $prazo ? 'atrasado' : 'dentro_do_prazo';
    }
}
