<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Event;

final readonly class ListEventsResult
{
    /** @param list<Event> $result */
    public function __construct(
        public array $result,
    ) {
    }
}
