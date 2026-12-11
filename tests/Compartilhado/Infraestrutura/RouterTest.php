<?php

declare(strict_types=1);

namespace Ingressos\Testes\Compartilhado\Infraestrutura;

use Ingressos\Compartilhado\Infraestrutura\Router;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Router::class)]
final class RouterTest extends TestCase
{
    public function test_achar_rota(): void
    {
        $router = new Router();

        $router->add('GET', '/teste', 'Testes');
        $result = $router->resolve('GET', '/teste');

        self::assertSame(200, $result['status']);
        self::assertSame('Testes', $result['handler']);
    }

    public function test_pegar_parametro_rota(): void
    {
        $router = new Router();
        $router->add('GET', '/teste/{id}', 'Testes');

        $result = $router->resolve('GET', '/teste/1');

        self::assertSame(200, $result['status']);
        self::assertSame(['id' => '1'], $result['params']);
    }

    public function test_pegar_parametro_letras(): void
    {
        $router = new Router();
        $router->add('GET', '/teste/{id}', 'Testes');

        self::assertSame(404, $router->resolve('GET', '/teste/zetelo')['status']);
    }

    public function test_pegar_metodo_errado_com_parametro_certo(): void
    {
        $router = new Router();
        $router->add('GET', '/teste/{id}', 'Testes');

        $result = $router->resolve('DELETE', '/teste/1');

        self::assertSame(405, $result['status']);
        self::assertSame(['GET'], $result['allowed']);
    }
}