<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Events;

readonly class ListEvents
{
    public function __construct(
        private Events $events,
    ) {
    }

    public function execute(): ListEventsResult
    {
        return new ListEventsResult($this->events->all());
    }
}
