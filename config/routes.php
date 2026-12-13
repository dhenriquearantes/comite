<?php
declare(strict_types=1);

use Ingressos\Catalogo\Infraestrutura\Http\EventsPage;

$router->add('GET', '/eventos', EventsPage::class);