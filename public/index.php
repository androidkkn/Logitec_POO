<?php
declare(strict_types=1);

$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!is_file($autoloadPath)) {
    http_response_code(500);
    exit('Erro: execute "composer dump-autoload" para gerar o autoloader.');
}

require_once $autoloadPath;

if (isset($_GET['url'])) {
    $url = $_GET['url'];
} else {
    $caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $url = trim($caminho ?: '/', '/');
    if ($url === '' || $url === 'index.php') {
        $url = 'chamado/index';
    }
}

if (!is_string($url)) {
    http_response_code(400);
    exit('<h1>Erro 400</h1><p>URL inválida.</p>');
}

$segmentos = explode('/', trim($url, '/'));
$controllerNome = ucfirst($segmentos[0]) . 'Controller';
$classeController = "App\\Controllers\\{$controllerNome}";
$metodo = $segmentos[1] ?? 'index';
$parametros = array_slice($segmentos, 2);
if (!isset($_GET['url'])) {
    $parametros = array_map('rawurldecode', $parametros);
}

if (!class_exists($classeController)) {
    http_response_code(404);
    exit('<h1>Erro 404</h1><p>Controlador não encontrado.</p>');
}

$controller = new $classeController();
if (str_starts_with($metodo, '__') || !is_callable([$controller, $metodo])) {
    http_response_code(404);
    exit('<h1>Erro 404</h1><p>Ação não encontrada.</p>');
}

session_start();

try {
    $controller->$metodo(...$parametros);
} catch (PDOException $erro) {
    error_log('Falha no banco de chamados: ' . $erro->getMessage());
    http_response_code(500);
    echo '<h1>Erro 500</h1><p>Não foi possível consultar ou gravar os chamados.</p>';
}
