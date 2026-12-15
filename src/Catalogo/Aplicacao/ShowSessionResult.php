<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Sector;
use Ingressos\Catalogo\Dominio\SessionStatus;

final readonly class ShowSessionResult
{
    /** @param list<Sector> $sectors */
    public function __construct(
        public \DateTimeImmutable $date,
        public SessionStatus $status,
        public array $sectors,
    ) {
    }
}
