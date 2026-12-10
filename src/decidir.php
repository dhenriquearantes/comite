<?php

declare(strict_types=1);

function decidir(string $caminho, string $versao): array
{
    if ($caminho === '/') {
        return ['status' => 200, 'corpo' => '<h1>Ingressos</h1>'];
    }

    if ($caminho === '/saude') {
        return ['status' => 200, 'corpo' => json_encode(['status' => 'ok', 'versao' => $versao])];
    }

    return ['status' => 404, 'corpo' => '<h1>Página não encontrada</h1>'];
}
