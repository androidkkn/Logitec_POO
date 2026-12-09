<?php
declare(strict_types=1);

use App\Core\View;
?>
<?php if (isset($mensagem) && $mensagem !== ''): ?>
    <p role="status"><?= View::escapar($mensagem) ?></p>
<?php endif; ?>
<?php if (!empty($erros)): ?>
    <ul role="alert">
        <?php foreach ($erros as $erro): ?>
            <li><?= View::escapar($erro) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
