<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

final readonly class Event
{
    public function __construct(
        public int $id,
        public string $name,
    ) {
    }
}
