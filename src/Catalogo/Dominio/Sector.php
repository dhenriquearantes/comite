<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

final readonly class Sector
{
    public function __construct(
        public string $name,
        public int $priceInCents,
    ) {
    }
}
