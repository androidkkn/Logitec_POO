<?php
declare(strict_types=1);

namespace App\Controllers;

class TecnicoController
{
    public function index(): void
    {
        $tecnicos = [
            ['id' => 1, 'nome' => 'Carlos Mendes', 'especialidade' => 'Redes e Infraestrutura'],
            ['id' => 2, 'nome' => 'Mariana Costa', 'especialidade' => 'Sistemas ERP'],
            ['id' => 3, 'nome' => 'Rafael Oliveira', 'especialidade' => 'Hardware e Suporte N1'],
        ];

        echo "<h2>LogiTech Sistemas - Equipe de Suporte Técnico</h2>";
        echo "<ul>";
        foreach ($tecnicos as $tecnico) {
            echo "<li>#{$tecnico['id']} - {$tecnico['nome']} ({$tecnico['especialidade']})</li>";
        }
        echo "</ul>";
    }

    public function perfil(string $id = '0'): void
    {
        $idSeguro = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');

        echo "<h2>Perfil do Técnico</h2>";
        echo "<p>Consultando ficha cadastral do técnico código: <strong>#{$idSeguro}</strong></p>";
    }
}
