<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $view, array $dados = []): void
    {
        $arquivoView = __DIR__ . '/../Views/' . $view . '.php';
        $escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        extract($dados, EXTR_SKIP);

        require __DIR__ . '/../Views/layout.php';
    }
}
