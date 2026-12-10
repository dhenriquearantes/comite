<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/decidir.php';

#[CoversFunction('decidir')]
final class DecidirTest extends TestCase
{
    public function test_home_200(): void
    {
        $resposta = decidir('/', 'dev');
        self::assertSame(200, $resposta['status']);
    }

    public function test_caminho_404(): void
    {
        $resposta = decidir('/nao-existe', 'dev');
        self::assertSame(404, $resposta['status']);
    }

    public function test_200_com_status_e_version(): void
    {
        $resposta = decidir('/saude', 'abc123');
        self::assertSame(200, $resposta['status']);
        self::assertSame('{"status":"ok","versao":"abc123"}', $resposta['corpo']);
    }
}
