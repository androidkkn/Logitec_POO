<?php
declare(strict_types=1);

namespace Config;

use PDO;

final class Database
{
    private static ?PDO $pdo = null;

    public static function getConexao(): PDO
    {
        if (self::$pdo === null) {
            $dsn = getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=logitec;charset=utf8mb4';
            $opcoes = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            if (str_starts_with($dsn, 'mysql:')) {
                $opcoes[PDO::ATTR_EMULATE_PREPARES] = false;
            }

            self::$pdo = new PDO($dsn, getenv('DB_USER') ?: null, getenv('DB_PASSWORD') ?: null, $opcoes);
        }

        return self::$pdo;
    }
}
