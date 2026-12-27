<?php

namespace Tests\Unit;

use App\Support\CicloTicket;
use DateTimeImmutable;
use DomainException;
use PHPUnit\Framework\TestCase;

class CicloTicketTest extends TestCase
{
    public function test_transicoes_permitidas(): void
    {
        self::assertSame('pendente', CicloTicket::transitar('aberto', 'pendente'));
        self::assertSame('aberto', CicloTicket::transitar('pendente', 'aberto'));
        self::assertSame('fechado', CicloTicket::transitar('aberto', 'fechado'));
    }

    public function test_um_ticket_fechado_nao_reabre(): void
    {
        $this->expectException(DomainException::class);
        CicloTicket::transitar('fechado', 'aberto');
    }

    public function test_situacao_do_prazo(): void
    {
        $prazo = new DateTimeImmutable('2026-01-10 12:00:00');
        $depois = new DateTimeImmutable('2026-01-11 12:00:00');
        self::assertSame('sem_prazo', CicloTicket::situacaoPrazo(null, $depois));
        self::assertSame('dentro_do_prazo', CicloTicket::situacaoPrazo($prazo, $prazo));
        self::assertSame('atrasado', CicloTicket::situacaoPrazo($prazo, $depois));
        self::assertSame('fechado_no_prazo', CicloTicket::situacaoPrazo($prazo, $depois, $prazo));
        self::assertSame('fechado_fora_do_prazo', CicloTicket::situacaoPrazo($prazo, $depois, $depois));
    }
}
