<?php

declare(strict_types=1);

use Ingressos\Catalogo\Aplicacao\ListEvents;
use Ingressos\Catalogo\Aplicacao\ShowEvent;
use Ingressos\Catalogo\Aplicacao\ShowSession;
use Ingressos\Catalogo\Infraestrutura\Http\EventPage;
use Ingressos\Catalogo\Infraestrutura\Http\EventsPage;
use Ingressos\Catalogo\Infraestrutura\Http\SessionPage;
use Ingressos\Catalogo\Infraestrutura\InMemoryEvents;
use Ingressos\Compartilhado\Infraestrutura\Container;
use Ingressos\Compartilhado\Infraestrutura\Router;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/decidir.php';

try {
    $router = new Router();
    require_once __DIR__ . '/../config/routes.php';

    $container = new Container();
    $container->set(
        EventsPage::class,
        fn () => new EventsPage(new ListEvents(new InMemoryEvents()))
    );
    $container->set(
        EventPage::class,
        fn () => new EventPage(new ShowEvent(new InMemoryEvents()))
    );
    $container->set(
        SessionPage::class,
        fn () => new SessionPage(new ShowSession(new InMemoryEvents()))
    );

    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $route = $router->resolve($method, $path);

    if ($route['status'] === 405) {
        http_response_code(405);
        header('Allow: ' . implode(', ', $route['allowed']));
        echo '<h1>Não permitido</h1>';
        return;
    }

    if ($route['handler'] !== null) {
        $response = $container->get($route['handler'])->handle(...$route['params']);
        http_response_code($response->status);
        echo $response->body;
        return;
    }

    $version = getenv('APP_VERSAO') ?: 'dev';
    $resposta = decidir($path, $version);

    http_response_code($resposta['status']);
    echo $resposta['corpo'];
} catch (Throwable $erro) {
    error_log((string) $erro);
    http_response_code(500);
    echo '<h1>Erro interno</h1>';
}