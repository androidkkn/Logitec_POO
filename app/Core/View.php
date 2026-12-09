<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function escapar(string $valor): string
    {
        return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfField(): string
    {
        $token = $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        return '<input type="hidden" name="csrf_token" value="' . self::escapar($token) . '">';
    }

    public static function render(string $view, array $dados = []): void
    {
        $arquivoView = __DIR__ . '/../Views/' . $view . '.php';
        extract($dados, EXTR_SKIP);

        require __DIR__ . '/../Views/layout.php';
    }
}
