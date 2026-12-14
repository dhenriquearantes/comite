<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\ShowEvent;
use Ingressos\Compartilhado\Infraestrutura\Response;

final readonly class EventPage
{
    public function __construct(
        private ShowEvent $showEvent,
    ) {
    }

    public function handle(string $id): Response
    {
        $result = $this->showEvent->execute((int) $id);

        return new Response(200, '<h1>Evento</h1><p>' . htmlspecialchars($result->name) . '</p>');
    }
}
