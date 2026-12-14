<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Aplicacao;

use Ingressos\Catalogo\Aplicacao\ShowEvent;
use Ingressos\Catalogo\Dominio\EventNotFound;
use Ingressos\Catalogo\Infraestrutura\InMemoryEvents;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ShowEvent::class)]
final class ShowEventTest extends TestCase
{
    public function test_retorna_primeiro_evento(): void
    {
        $showEvent = new ShowEvent(new InMemoryEvents());

        $result = $showEvent->execute(1);

        $this->assertSame('Apresentação do Manoel gomes', $result->name);
    }

    public function test_evento_inexistente(): void
    {
        $showEvent = new ShowEvent(new InMemoryEvents());

        $this->expectException(EventNotFound::class);

        $showEvent->execute(999);
    }

    public function test_retorna_primeiro_evento_com_sessoes(): void
    {
        $showEvent = new ShowEvent(new InMemoryEvents());

        $result = $showEvent->execute(1);

        $this->assertCount(2, $result->sessions);
    }    
}
