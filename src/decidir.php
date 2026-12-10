<?php

declare(strict_types=1);

/**
 * @return array{status: int, corpo: string}
 */
function decidir(string $caminho, string $versao): array
{
    if ($caminho === '/') {
        return ['status' => 200, 'corpo' => '<h1>Ingressos</h1>'];
    }

    if ($caminho === '/saude') {
        return [
            'status' => 200, 
            'corpo' => json_encode(
                ['status' => 'ok', 'versao' => $versao], JSON_THROW_ON_ERROR)];
    }

    return ['status' => 404, 'corpo' => '<h1>Página não encontrada</h1>'];
}