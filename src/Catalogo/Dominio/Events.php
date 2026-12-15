<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

interface Events
{
    /** @return list<Event> */
    public function all(): array;

    public function find(int $id): ?Event;

    public function findSession(int $id): ?Session;
}
