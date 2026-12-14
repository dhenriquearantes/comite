<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\ListEvents;
use Ingressos\Catalogo\Aplicacao\ListEventsResult;
use Ingressos\Catalogo\Dominio\Event;
use Ingressos\Catalogo\Dominio\Place;
use Ingressos\Catalogo\Infraestrutura\Http\EventsPage;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(EventsPage::class)]
final class EventsPageTest extends TestCase
{
    public function test_listar_eventos_200(): void
    {

        $listEvents = new readonly class extends ListEvents {
            public function __construct() {
            }

            public function execute(): ListEventsResult
            {
                return new ListEventsResult([new Event(1, 'Show Manoel Gomes', new Place('Centro de eventos', 'Santo Antonio'), [])]);
            }
        };

        $page = new EventsPage($listEvents);

        $response = $page->handle();

        self::assertSame(200, $response->status);
        self::assertStringContainsString('Show Manoel Gomes', $response->body);
    }
}