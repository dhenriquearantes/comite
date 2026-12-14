<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Dominio;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Ingressos\Catalogo\Dominio\SessionStatus;

#[CoversClass(SessionStatus::class)]
final class SessionStatusTest extends TestCase
{
    public function test_venda_compra_aceita(): void
    {
        self::assertTrue(SessionStatus::OnSale->acceptsPurchase());
    }
    
}