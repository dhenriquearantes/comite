<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Place;
use Ingressos\Catalogo\Dominio\Session;

final readonly class ShowEventResult
{
    /** @param list<Session> $sessions */ 
    public function __construct(
        public string $name,
        public Place $place,
        public array $sessions,
    ) {
    }
}
