<?php
declare(strict_types=1);

use App\Core\View;
?>
<?php require __DIR__ . '/../partials/alertas.php'; ?>
<form method="post" action="?url=chamado/salvar">
    <?= View::csrfField() ?>
    <?php require __DIR__ . '/formulario.php'; ?>
    <button type="submit">Salvar</button>
    <a href="?url=chamado/index">Voltar</a>
</form>
