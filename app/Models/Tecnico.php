<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

final class Tecnico extends BaseModel
{
    protected string $tabela = 'tecnicos';

    public function listarAtivos(): array
    {
        return $this->pdo
            ->query('SELECT id, nome, especialidade, ativo FROM tecnicos WHERE ativo = TRUE ORDER BY nome, id')
            ->fetchAll();
    }

    public function criar(string $nome, string $especialidade): bool
    {
        $nome = trim($nome);
        $especialidade = trim($especialidade);
        if (preg_match('/^.{1,120}$/u', $nome) !== 1 || preg_match('/^.{1,120}$/u', $especialidade) !== 1) {
            throw new InvalidArgumentException('Informe nome e especialidade com até 120 caracteres cada.');
        }

        $consulta = $this->pdo->prepare(
            'INSERT INTO tecnicos (nome, especialidade) VALUES (:nome, :especialidade)'
        );

        return $consulta->execute(['nome' => $nome, 'especialidade' => $especialidade]);
    }
}
