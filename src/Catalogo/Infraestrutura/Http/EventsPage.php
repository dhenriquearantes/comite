<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\ListEvents;
use Ingressos\Compartilhado\Infraestrutura\Response;

final readonly class EventsPage
{
    public function __construct(
        private ListEvents $listEvents,
    ) {
    }

    public function handle(): Response
    {
        $html = '';
        $result = $this->listEvents->execute();
        foreach ($result->result as $event) {
            $html = $html . '<li>' . htmlspecialchars($event->name) . '</li>';
        }
        return new Response(200, "<h1>Eventos</h1><ul>{$html}</ul>");
    }
}