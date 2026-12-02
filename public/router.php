<?php

declare(strict_types=1);

$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Deixa o servidor embutido atender requisições de arquivos existentes.
if (is_string($caminho) && is_file(__DIR__ . rawurldecode($caminho))) {
    return false;
}

require_once __DIR__ . '/index.php';
