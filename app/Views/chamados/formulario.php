<?php
declare(strict_types=1);
?>
<?php if ($erros !== []): ?>
    <ul role="alert">
        <?php foreach ($erros as $erro): ?>
            <li><?= $escapar($erro) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<form method="post" action="?url=chamado/<?= $escapar($acao) ?>">
    <?php if (isset($chamado['id'])): ?>
        <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">
    <?php endif; ?>
    <p><label>Título <input name="titulo" value="<?= $escapar($chamado['titulo']) ?>" maxlength="255" required></label></p>
    <p><label>Descrição <textarea name="descricao" required><?= $escapar($chamado['descricao']) ?></textarea></label></p>
    <p><label>Prioridade
        <select name="prioridade">
            <?php foreach ($prioridades as $prioridade): ?>
                <option value="<?= $escapar($prioridade) ?>" <?= $chamado['prioridade'] === $prioridade ? 'selected' : '' ?>>
                    <?= $escapar($prioridade === 'Media' ? 'Média' : $prioridade) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label></p>
    <?php if (isset($statusPermitidos)): ?>
        <p><label>Status
            <select name="status">
                <?php foreach ($statusPermitidos as $status): ?>
                    <option value="<?= $escapar($status) ?>" <?= $chamado['status'] === $status ? 'selected' : '' ?>>
                        <?= $escapar($status === 'Concluido' ? 'Concluído' : $status) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label></p>
    <?php endif; ?>
    <button type="submit">Salvar</button>
    <a href="?url=chamado/index">Voltar</a>
</form>
