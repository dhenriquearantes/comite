<?php

declare(strict_types=1);

namespace Ingressos\Testes\Compartilhado\Infraestrutura;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Ingressos\Compartilhado\Infraestrutura\Response;

#[CoversClass(Response::class)]
final class ResponseTest extends TestCase
{
    public function test_200_com_stats_e_body(): void
    {
        $response = new Response(200, 'ok');

        self::assertSame(200, $response->status);
        self::assertSame('ok', $response->body);
    }
    
}