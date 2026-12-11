<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Aplicacao;

use Ingressos\Catalogo\Aplicacao\ListEvents;
use Ingressos\Catalogo\Infraestrutura\InMemoryEvents;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ListEvents::class)]
final class ListEventsTest extends TestCase
{
    public function test_lists_registered_events(): void
    {
        $listEvents = new ListEvents(new InMemoryEvents());

        $result = $listEvents->execute();

        self::assertCount(3, $result->result);
    }
}
