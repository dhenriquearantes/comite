<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Events;
use Ingressos\Catalogo\Dominio\SessionNotFound;

readonly class ShowSession
{
    public function __construct(
        private Events $events,
    ) {
    }

    public function execute(int $id): ShowSessionResult
    {
        $session = $this->events->findSession($id);

        if ($session === null) {
            throw new SessionNotFound("Nao encontrada - ({$id})");
        }

        return new ShowSessionResult(
            $session->date,
            $session->status,
            $session->sectors,
        );
    }
}
