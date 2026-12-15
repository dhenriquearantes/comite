<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\ShowSession;
use Ingressos\Catalogo\Aplicacao\ShowSessionResult;
use Ingressos\Catalogo\Dominio\Sector;
use Ingressos\Catalogo\Dominio\SessionNotFound;
use Ingressos\Catalogo\Dominio\SessionStatus;
use Ingressos\Catalogo\Infraestrutura\Http\SessionPage;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SessionPage::class)]
final class SessionPageTest extends TestCase
{
    public function test_mostra_sessao_com_setores_e_precos(): void
    {
        $showSession = new readonly class extends ShowSession {
            public function __construct()
            {
            }

            public function execute(int $id): ShowSessionResult
            {
                return new ShowSessionResult(
                    new \DateTimeImmutable('2027-01-01 20:40'),
                    SessionStatus::OnSale,
                    [new Sector('pista', 7500)],
                );
            }
        };

        $page = new SessionPage($showSession);
        $response = $page->handle('1');

        self::assertSame(200, $response->status);
        self::assertStringContainsString('01/01/2027 20:40', $response->body);
        self::assertStringContainsString('pista - R$ 75,00', $response->body);
    }

    public function test_sessao_inexistente_404(): void
    {
        $showSession = new readonly class extends ShowSession {
            public function __construct()
            {
            }

            public function execute(int $id): ShowSessionResult
            {
                throw new SessionNotFound();
            }
        };

        $page = new SessionPage($showSession);
        $response = $page->handle('999');

        self::assertSame(404, $response->status);
    }
}
