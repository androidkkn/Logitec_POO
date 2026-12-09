<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;

final class Chamado
{
    public const PRIORIDADES = ['Baixa', 'Media', 'Alta'];
    public const CONCLUIDO = 'Concluido';
    public const STATUS = ['Aberto', 'Em Andamento', self::CONCLUIDO];

    public function listarTodos(): array
    {
        return Database::getConexao()
            ->query('SELECT id, titulo, descricao, prioridade, status FROM chamados ORDER BY id DESC')
            ->fetchAll();
    }

    public function listarPorStatus(string $status): array
    {
        $consulta = Database::getConexao()->prepare(
            'SELECT id, titulo, descricao, prioridade, status FROM chamados WHERE status = :status ORDER BY id DESC'
        );
        $consulta->execute(['status' => $status]);

        return $consulta->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $consulta = Database::getConexao()->prepare(
            'SELECT id, titulo, descricao, prioridade, status FROM chamados WHERE id = :id'
        );
        $consulta->execute(['id' => $id]);

        $chamado = $consulta->fetch();
        return $chamado === false ? null : $chamado;
    }

    public function criar(string $titulo, string $descricao, string $prioridade): void
    {
        $consulta = Database::getConexao()->prepare(
            'INSERT INTO chamados (titulo, descricao, prioridade, status)
             VALUES (:titulo, :descricao, :prioridade, :status)'
        );
        $consulta->execute([
            'titulo' => $titulo,
            'descricao' => $descricao,
            'prioridade' => $prioridade,
            'status' => 'Aberto',
        ]);
    }

    public function atualizar(int $id, string $titulo, string $descricao, string $prioridade, string $status): void
    {
        $consulta = Database::getConexao()->prepare(
            'UPDATE chamados SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade,
             status = :status WHERE id = :id'
        );
        $consulta->execute([
            'id' => $id,
            'titulo' => $titulo,
            'descricao' => $descricao,
            'prioridade' => $prioridade,
            'status' => $status,
        ]);
    }

    public function excluir(int $id): void
    {
        $consulta = Database::getConexao()->prepare(
            'DELETE FROM chamados WHERE id = :id'
        );
        $consulta->execute(['id' => $id]);
    }
}
