<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

use Closure;

final class Container
{
    /** @var array<string, Closure(self): object> */
    private array $instances = [];

    /** @param Closure(self): object $closure */
    public function set(string $id, Closure $closure): void
    {
        $this->instances[$id] = $closure;
    }

    public function get(string $id): object
    {
        return $this->instances[$id]($this);
    }
}
