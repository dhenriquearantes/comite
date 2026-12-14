<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\ShowEvent;
use Ingressos\Catalogo\Aplicacao\ShowEventResult;
use Ingressos\Catalogo\Dominio\EventNotFound;
use Ingressos\Catalogo\Dominio\Place;
use Ingressos\Catalogo\Dominio\Session;
use Ingressos\Catalogo\Dominio\SessionStatus;
use Ingressos\Catalogo\Infraestrutura\Http\EventPage;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(EventPage::class)]
final class EventPageTest extends TestCase
{
    public function test_mostra_evento_200(): void
    {
        $showEvent = new readonly class extends ShowEvent {
            public function __construct()
            {
            }

            public function execute(int $id): ShowEventResult
            {
                return new ShowEventResult('Show Manoel Gomes', new Place('Centro de eventos', 'Santo Antonio'), []);
            }
        };

        $page = new EventPage($showEvent);
        $response = $page->handle('1');

        self::assertSame(200, $response->status);
        self::assertStringContainsString('Show Manoel Gomes', $response->body);
    }

        public function test_mostra_evento_999(): void
    {
        $showEvent = new readonly class extends ShowEvent {
            public function __construct()
            {
            }

            public function execute(int $id): ShowEventResult
            {
                throw new EventNotFound();
            }
        };

        $page = new EventPage($showEvent);
        $response = $page->handle('999');

        self::assertSame(404, $response->status);
    }
    
    public function test_mostra_evento_com_sessoes(): void
    {
        $showEvent = new readonly class extends ShowEvent {
            public function __construct()
            {
            }

            public function execute(int $id): ShowEventResult
            {
                return new ShowEventResult(
                    'Show Manoel Gomes',
                    new Place('Centro de eventos', 'Santo Antonio'),
                    [
                        new Session(
                            1,
                            new \DateTimeImmutable('2027-01-01 20:00'),
                            SessionStatus::OnSale,
                            []
                        )
                    ]
                );
            }
        };

        $page = new EventPage($showEvent);
        $response = $page->handle('1');

        self::assertSame(200, $response->status);
        self::assertStringContainsString('Show Manoel Gomes', $response->body);
        self::assertStringContainsString('Centro de eventos', $response->body); 
        self::assertStringContainsString('01/01/2027 20:00', $response->body);        
    }

}
