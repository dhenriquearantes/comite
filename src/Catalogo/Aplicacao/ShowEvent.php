<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\EventNotFound;
use Ingressos\Catalogo\Dominio\Events;

readonly class ShowEvent
{
    public function __construct(
        private Events $events,
    ) {
    }

    public function execute(int $id): ShowEventResult
    {
        $event = $this->events->find($id);

        if ($event === null) {
            throw new EventNotFound("Evento não encontrado - ({$id})");
        }

        return new ShowEventResult(
            $event->name, 
            $event->place, 
            $event->sessions
            );
    }
}
