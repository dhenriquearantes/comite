<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

final readonly class Event
{
    /** @param list<Session> $sessions */
    public function __construct(
        public int $id,
        public string $name,
        public Place $place,
        public array $sessions
    ) {
    }
}
