<?php
declare(strict_types=1);

use App\Core\View;
?>
<?php if ($mensagem !== null): ?>
    <p role="status"><?= View::escapar($mensagem) ?></p>
<?php endif; ?>
<p><a href="?url=chamado/criar">Novo chamado</a></p>
<nav aria-label="Filtrar por status">
    <a href="?url=chamado/index" <?= $statusAtual === null ? 'aria-current="page"' : '' ?>>Todos</a>
    <?php foreach ($statusPermitidos as $status): ?>
        <a href="?url=chamado/filtrar/<?= rawurlencode($status) ?>" <?= $statusAtual === $status ? 'aria-current="page"' : '' ?>>
            <?= View::escapar($status === 'Concluido' ? 'Concluído' : $status) ?>
        </a>
    <?php endforeach; ?>
</nav>
<?php if ($chamados === []): ?>
    <p><?= $statusAtual === null ? 'Nenhum chamado cadastrado.' : 'Nenhum chamado com esse status.' ?></p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Código</th><th>Título</th><th>Prioridade</th><th>Status</th><th>Técnico</th><th>Ações</th></tr>
        </thead>
        <tbody>
            <?php foreach ($chamados as $chamado): ?>
                <tr>
                    <td>#<?= (int) $chamado['id'] ?></td>
                    <td><?= View::escapar($chamado['titulo']) ?></td>
                    <td><?= View::escapar($chamado['prioridade']) ?></td>
                    <td><?= View::escapar($chamado['status']) ?></td>
                    <td><?= View::escapar($chamado['tecnico_nome'] ?? 'Sem responsável') ?></td>
                    <td>
                        <a href="?url=chamado/editar/<?= (int) $chamado['id'] ?>">Editar</a>
                        <?php if ($chamado['status'] !== \App\Models\Chamado::CONCLUIDO): ?>
                            <form method="post" action="?url=chamado/excluir">
                                <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">
                                <button type="submit">Excluir</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
