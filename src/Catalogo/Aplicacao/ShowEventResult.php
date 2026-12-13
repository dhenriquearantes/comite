<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

final readonly class ShowEventResult
{
    public function __construct(
        public string $name,
    ) {
    }
}
