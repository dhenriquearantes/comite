<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

enum SessionStatus: string
{
    case OnSale = 'on_sale';
    case SoldOut = 'sold_out';
    case Closed = 'closed';

    public function acceptsPurchase(): bool
    {
        return $this === self::OnSale;
    }
}
