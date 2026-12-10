<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/decidir.php';

try {
    $caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $versao = getenv('APP_VERSAO') ?: 'dev';
    $resposta = decidir($caminho, $versao);
    http_response_code($resposta['status']);
    echo $resposta['corpo'];
} catch (Throwable $erro) {
    error_log((string) $erro);
    http_response_code(500);
    echo '<h1>Erro interno</h1>';
}
