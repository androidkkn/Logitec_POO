<?php
declare(strict_types=1);

use App\Core\View;
?>
<?php require __DIR__ . '/../partials/alertas.php'; ?>
<form method="post" action="?url=chamado/atualizar">
    <?= View::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">
    <?php require __DIR__ . '/formulario.php'; ?>
    <p><label>Status
        <select name="status" required>
            <?php if (!in_array($chamado['status'], $statusPermitidos, true)): ?>
                <option value="" selected disabled>Selecione um status</option>
            <?php endif; ?>
            <?php foreach ($statusPermitidos as $status): ?>
                <option value="<?= View::escapar($status) ?>" <?= $chamado['status'] === $status ? 'selected' : '' ?>>
                    <?= View::escapar($status === 'Concluido' ? 'Concluído' : $status) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label></p>
    <button type="submit">Salvar alterações</button>
    <a href="?url=chamado/index">Voltar</a>
</form>
