
<?php

require_once __DIR__ . "/../core/Database.php";
require_once __DIR__ . "/../core/Router.php";

$pdo = Database::conectar();

$router = new Router();

require_once __DIR__ . "/../routes/web.php";

// Identifica a URL acessada
$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Identifica o caminho da pasta public
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

// Remove o caminho inicial do projeto
if ($base !== '' && str_starts_with($uri, $base)) {
    $uri = substr($uri, strlen($base));
}

// Define a rota inicial
if ($uri === '' || $uri === '/') {
    $uri = '/login';
}

// Identifica o método HTTP
$metodo = $_SERVER['REQUEST_METHOD'];

// Executa a rota
$router->dispatch($metodo, $uri, $pdo);
