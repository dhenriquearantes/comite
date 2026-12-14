<?php
declare(strict_types=1);

use Ingressos\Catalogo\Infraestrutura\Http\EventPage;
use Ingressos\Catalogo\Infraestrutura\Http\EventsPage;

$router->add('GET', '/eventos', EventsPage::class);
$router->add('GET', '/eventos/{id}', EventPage::class);
