<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

abstract class BaseModel
{
    protected PDO $pdo;
    protected string $tabela;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    public function buscarPorId(int $id): ?array
    {
        $consulta = $this->pdo->prepare("SELECT * FROM {$this->tabela} WHERE id = :id");
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();

        $registro = $consulta->fetch();
        return $registro === false ? null : $registro;
    }

    public function excluir(int $id): bool
    {
        $consulta = $this->pdo->prepare("DELETE FROM {$this->tabela} WHERE id = :id");
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();

        return $consulta->rowCount() > 0;
    }
}
