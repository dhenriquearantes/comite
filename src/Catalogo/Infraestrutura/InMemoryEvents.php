<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura;

use Ingressos\Catalogo\Dominio\Event;
use Ingressos\Catalogo\Dominio\Events;

final class InMemoryEvents implements Events
{
    public function all(): array
    {
        return [
            new Event(1, 'Apresentação do Manoel gomes'),
            new Event(2, 'Confraternização - Empresa'),
            new Event(3, 'Show Pedra Leticia'),
        ];
    }
}
