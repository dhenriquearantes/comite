<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

final readonly class Session
{
    /** @param list<Sector> $sectors */
    public function __construct(
        public int $id,
        public \DateTimeImmutable $date,
        public SessionStatus $status,
        public array $sectors
    ) {
    }
}
