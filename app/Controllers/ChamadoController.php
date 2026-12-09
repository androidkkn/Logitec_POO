<?php
declare(strict_types=1);

namespace App\Controllers;

class ChamadoController
{
    public function index(): void
    {
        echo "<h2>LogiTech Sistemas - Listagem de Chamados </h2>";
        echo "<p> Rota padrao adicionada com sucesso</p>";
    }

    public function criar(): void
    {
        echo "Criado com sucesso";
    }
}
