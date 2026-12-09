<?php
declare(strict_types=1);

namespace App\Models;

final class Chamado extends BaseModel
{
    public const PRIORIDADES = ['Baixa', 'Media', 'Alta'];
    public const CONCLUIDO = 'Concluido';
    public const STATUS = ['Aberto', 'Em Andamento', self::CONCLUIDO];

    private const CONSULTA_LISTAGEM = '
        SELECT c.id, c.titulo, c.descricao, c.prioridade, c.status, c.tecnico_id, t.nome AS tecnico_nome
        FROM chamados AS c
        LEFT JOIN tecnicos AS t ON t.id = c.tecnico_id';

    protected string $tabela = 'chamados';

    public function listarTodos(): array
    {
        return $this->pdo
            ->query(self::CONSULTA_LISTAGEM . ' ORDER BY c.id DESC')
            ->fetchAll();
    }

    public function listarPorStatus(string $status): array
    {
        $consulta = $this->pdo->prepare(
            self::CONSULTA_LISTAGEM . ' WHERE c.status = :status ORDER BY c.id DESC'
        );
        $consulta->execute(['status' => $status]);

        return $consulta->fetchAll();
    }

    public function criar(string $titulo, string $descricao, string $prioridade): void
    {
        $consulta = $this->pdo->prepare(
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

    public function atualizar(int $id, string $titulo, string $descricao, string $prioridade, string $status): bool
    {
        $consulta = $this->pdo->prepare(
            'UPDATE chamados SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade,
             status = :status WHERE id = :id
             AND (status <> :concluido OR prioridade = :prioridadeSolicitada)'
        );
        $consulta->execute([
            'id' => $id,
            'titulo' => $titulo,
            'descricao' => $descricao,
            'prioridade' => $prioridade,
            'status' => $status,
            'concluido' => self::CONCLUIDO,
            'prioridadeSolicitada' => $prioridade,
        ]);

        if ($consulta->rowCount() > 0) {
            return true;
        }

        // Alguns drivers contam apenas linhas cujo conteúdo mudou.
        $atual = $this->buscarPorId($id);
        return $atual !== null
            && $atual['titulo'] === $titulo
            && $atual['descricao'] === $descricao
            && $atual['prioridade'] === $prioridade
            && $atual['status'] === $status;
    }

    public function excluir(int $id): bool
    {
        $consulta = $this->pdo->prepare('DELETE FROM chamados WHERE id = :id AND status <> :concluido');
        $consulta->execute(['id' => $id, 'concluido' => self::CONCLUIDO]);

        return $consulta->rowCount() > 0;
    }
}
