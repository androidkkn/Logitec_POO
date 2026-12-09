<?php
declare(strict_types=1);
?>
<?php if ($mensagem !== null): ?>
    <p role="status"><?= $escapar($mensagem) ?></p>
<?php endif; ?>
<p><a href="?url=chamado/criar">Novo chamado</a></p>
<?php if ($chamados === []): ?>
    <p>Nenhum chamado cadastrado.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Código</th><th>Título</th><th>Prioridade</th><th>Status</th><th>Ações</th></tr>
        </thead>
        <tbody>
            <?php foreach ($chamados as $chamado): ?>
                <tr>
                    <td>#<?= (int) $chamado['id'] ?></td>
                    <td><?= $escapar($chamado['titulo']) ?></td>
                    <td><?= $escapar($chamado['prioridade']) ?></td>
                    <td><?= $escapar($chamado['status']) ?></td>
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
