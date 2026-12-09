<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escapar($tituloPagina) ?> | LogiTech</title>
</head>
<body>
    <main>
        <h1><?= $escapar($tituloPagina) ?></h1>
        <?php require $arquivoView; ?>
    </main>
</body>
</html>
