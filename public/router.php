<?php
declare(strict_types=1);

$caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$caminhoDecodificado = is_string($caminho) ? rawurldecode($caminho) : '';

// Deixa o servidor embutido entregar apenas arquivos de dentro de public/.
if (!str_contains($caminhoDecodificado, "\0")) {
    $arquivo = realpath(__DIR__ . $caminhoDecodificado);
    if ($arquivo !== false && str_starts_with($arquivo, __DIR__ . DIRECTORY_SEPARATOR) && is_file($arquivo)) {
        return false;
    }
}

require_once __DIR__ . '/index.php';
