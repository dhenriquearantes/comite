<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura;

use Ingressos\Catalogo\Dominio\Event;
use Ingressos\Catalogo\Dominio\Events;

final class InMemoryEvents implements Events
{
    private const EVENTS = [
        1 => 'Apresentação do Manoel gomes',
        2 => 'Confraternização - Empresa',
        3 => 'Show Pedra Leticia',
    ];

    public function all(): array
    {
        $events = [];

        foreach (self::EVENTS as $id => $name) {
            $events[] = new Event($id, $name);
        }

        return $events;
    }

    public function find(int $id): ?Event
    {
        if (!isset(self::EVENTS[$id])) {
            return null;
        }

        return new Event($id, self::EVENTS[$id]);
    }
}
