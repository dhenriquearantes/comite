<?php

declare(strict_types=1);

namespace Ingressos\Testes\Compartilhado\Infraestrutura;

use Ingressos\Compartilhado\Infraestrutura\Container;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Container::class)]
final class ContainerTest extends TestCase
{
    public function test_devolve_o_servico_registrado(): void
    {
        $container = new Container();
        $container->set('service', function (): object {
            return new \stdClass();
        });

        $service = $container->get('service');

        self::assertInstanceOf(\stdClass::class, $service);
    }
}