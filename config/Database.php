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
            $dsn = getenv('DB_DSN') ?: 'pgsql:host=192.168.10.53;port=5432;dbname=logitec';
            $usuario = getenv('DB_USER');
            $senha = getenv('DB_PASSWORD');
            $opcoes = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            if (str_starts_with($dsn, 'pgsql:') || str_starts_with($dsn, 'mysql:')) {
                $opcoes[PDO::ATTR_EMULATE_PREPARES] = false;
            }

            self::$pdo = new PDO(
                $dsn,
                $usuario === false ? 'postgres' : $usuario,
                $senha === false ? null : $senha,
                $opcoes,
            );
        }

        return self::$pdo;
    }
}
