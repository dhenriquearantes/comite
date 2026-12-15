<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Aplicacao;

use Ingressos\Catalogo\Aplicacao\ShowSession;
use Ingressos\Catalogo\Dominio\SessionNotFound;
use Ingressos\Catalogo\Dominio\SessionStatus;
use Ingressos\Catalogo\Infraestrutura\InMemoryEvents;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ShowSession::class)]
final class ShowSessionTest extends TestCase
{
    public function test_retorna_sessao_com_setores(): void
    {
        $showSession = new ShowSession(new InMemoryEvents());

        $result = $showSession->execute(3);

        $this->assertSame(SessionStatus::Closed, $result->status);
        $this->assertCount(2, $result->sectors);
    }

    public function test_sessao_inexistente(): void
    {
        $showSession = new ShowSession(new InMemoryEvents());

        $this->expectException(SessionNotFound::class);

        $showSession->execute(999);
    }
}
