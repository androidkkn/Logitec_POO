<?php
declare(strict_types=1);

use App\Core\View;
?>
<?php if ($erros !== []): ?>
    <ul role="alert">
        <?php foreach ($erros as $erro): ?>
            <li><?= View::escapar($erro) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<p><label>Título <input name="titulo" value="<?= View::escapar($chamado['titulo']) ?>" maxlength="255" required></label></p>
<p><label>Descrição <textarea name="descricao" required><?= View::escapar($chamado['descricao']) ?></textarea></label></p>
<p><label>Prioridade
    <select name="prioridade" required>
        <?php if (!in_array($chamado['prioridade'], $prioridades, true)): ?>
            <option value="" selected disabled>Selecione uma prioridade</option>
        <?php endif; ?>
        <?php foreach ($prioridades as $prioridade): ?>
            <option value="<?= View::escapar($prioridade) ?>" <?= $chamado['prioridade'] === $prioridade ? 'selected' : '' ?>>
                <?= View::escapar($prioridade === 'Media' ? 'Média' : $prioridade) ?>
            </option>
        <?php endforeach; ?>
    </select>
</label></p>
