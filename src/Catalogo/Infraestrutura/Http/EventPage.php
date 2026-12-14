<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\ShowEvent;
use Ingressos\Catalogo\Dominio\EventNotFound;
use Ingressos\Compartilhado\Infraestrutura\Response;

final readonly class EventPage
{
    public function __construct(
        private ShowEvent $showEvent,
    ) {
    }

    public function handle(string $id): Response
    {
        try {
            $result = $this->showEvent->execute((int) $id);

            $sessions = ''; 

            foreach ($result->sessions as $session) {
                $sessions = $sessions . '<li>' . $session->date->format('d/m/Y H:i') . '</li>';
            }

            return new Response(
                200,
                '<h1>Evento</h1><p>' . htmlspecialchars($result->name) . '</p>'
                    . '<p>' . htmlspecialchars($result->place->name) . '</p>'
                    . '<ul>' . $sessions . '</ul>'
            );
        } catch (EventNotFound) {
            return new Response(404, '<h1>Não encontrado!</h1>');
        }
    }
}
