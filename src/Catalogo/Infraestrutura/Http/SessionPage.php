<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\ShowSession;
use Ingressos\Catalogo\Dominio\SessionNotFound;
use Ingressos\Compartilhado\Infraestrutura\Response;

final readonly class SessionPage
{
    public function __construct(
        private ShowSession $showSession,
    ) {
    }

    public function handle(string $id): Response
    {
        try {
            $result = $this->showSession->execute((int) $id);

            $sectors = '';

            foreach ($result->sectors as $sector) {
                $price = number_format($sector->priceInCents / 100, 2, ',', '.');
                $sectors = $sectors . '<li>' . htmlspecialchars($sector->name) . ' - R$ ' . $price . '</li>';
            }

            return new Response(
                200,
                '<h1>Sessão</h1><p>' . $result->date->format('d/m/Y H:i') . '</p>'
                    . '<ul>' . $sectors . '</ul>'
            );
        } catch (SessionNotFound) {
            return new Response(404, '<h1>Não encontrado!</h1>');
        }
    }
}
