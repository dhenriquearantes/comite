<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final class Router
{
    /** @var list<array{method: string, path: string, handler: string}> */
    private array $routes = [];

    public function add(string $method, string $path, string $handler): void
    {
        $this->routes[] = ['method' => $method, 'path' => $path, 'handler' => $handler];
    }

    /**
     * @return array{status: int, handler: string|null, params: array<string, string>, allowed: list<string>}
     */
    public function resolve(string $method, string $path): array
    {
        $allowed = [];

        foreach ($this->routes as $route) {
            $pattern = '#^' . str_replace('{id}', '(?P<id>\d+)', $route['path']) . '$#';

            if (preg_match($pattern, $path, $matches) !== 1) {
                continue;
            }

            if ($route['method'] !== $method) {
                $allowed[] = $route['method'];
                continue;
            }

            $params = isset($matches['id']) ? ['id' => $matches['id']] : [];

            return ['status' => 200, 'handler' => $route['handler'], 'params' => $params, 'allowed' => []];
        }

        return ['status' => $allowed === [] ? 404 : 405, 'handler' => null, 'params' => [], 'allowed' => $allowed];
    }
}