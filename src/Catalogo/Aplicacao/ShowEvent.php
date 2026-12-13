<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Events;

readonly class ShowEvent
{
    public function __construct(
        private Events $events,
    ) {
    }

    public function execute(int $id): ShowEventResult
    {
        return new ShowEventResult($this->events->find($id));
    }
}
