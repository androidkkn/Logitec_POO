# LogiTech Sistemas

Aplicação PHP MVC para registrar, listar, filtrar, editar e excluir chamados técnicos. Chamados concluídos ficam protegidos contra exclusão e alteração de prioridade.

## Requisitos

- PHP 8.1 ou superior, com a extensão PDO PostgreSQL (`pdo_pgsql`).
- Composer.
- Acesso a um servidor PostgreSQL e ao cliente `psql` para importar o schema.

## Instalação

Na raiz do projeto, gere o autoloader:

```sh
composer dump-autoload
```

Crie o banco `logitec` se ele ainda não existir e importe o [script SQL do PostgreSQL](config/schema.sql). Nos exemplos, substitua `127.0.0.1` pelo endereço do servidor quando o PostgreSQL estiver em outra máquina. Use uma conta com permissão para executar o schema.

```sh
createdb -h 127.0.0.1 -U postgres logitec
psql -h 127.0.0.1 -U postgres -d logitec -v ON_ERROR_STOP=1 -f config/schema.sql
```

Configure o endereço e a credencial da aplicação e inicie o servidor PHP.

### Linux com Bash

```bash
export DB_DSN='pgsql:host=127.0.0.1;port=5432;dbname=logitec'
export DB_USER='postgres'
read -rsp 'Senha do PostgreSQL: ' DB_PASSWORD
printf '\n'
export DB_PASSWORD
php -S localhost:8000 -t public public/router.php
```

### Windows com PowerShell

```powershell
$env:DB_DSN = 'pgsql:host=127.0.0.1;port=5432;dbname=logitec'
$env:DB_USER = 'postgres'
$senha = Read-Host 'Senha do PostgreSQL' -AsSecureString
$env:DB_PASSWORD = [System.Net.NetworkCredential]::new('', $senha).Password
try {
    php -S localhost:8000 -t public public/router.php
} finally {
    Remove-Item Env:DB_PASSWORD -ErrorAction SilentlyContinue
}
```

Em um banco MySQL da etapa anterior que já tenha a tabela `chamados`, o relacionamento com técnicos está na [migração MySQL](config/migrations/002_tecnicos.mysql.sql).

## Como conferir o MVP

1. Abra [a listagem](http://localhost:8000/), crie um chamado e confira os filtros por status.
2. Edite o chamado, marque-o como concluído e confira que a aplicação bloqueia sua exclusão e a alteração de prioridade.
3. No Postman ou Insomnia, envie `GET` para [a API de chamados](http://localhost:8000/?url=chamado/apiListar) e confira o status `200` e o cabeçalho `application/json; charset=utf-8`.

As operações de escrita usam `POST`, token CSRF por sessão e redirecionamento após o envio do formulário.
