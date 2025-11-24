<?php
namespace App\Core;


class Router
{
protected $routes = [];


public function get($path, $handler)
{
$this->addRoute('GET', $path, $handler);
}


public function post($path, $handler)
{
$this->addRoute('POST', $path, $handler);
}


protected function addRoute($method, $path, $handler)
{
$this->routes[] = compact('method', 'path', 'handler');
}


public function dispatch($uri, $requestMethod)
{
$uri = parse_url($uri, PHP_URL_PATH);

// remove o prefixo do diretório público
$base = '/projeto/public';
if (strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base));
}

if ($uri === '') $uri = '/';

foreach ($this->routes as $route) {
if ($route['method'] !== $requestMethod) continue;
$pattern = "#^" . preg_replace('/\\{([a-zA-Z0-9_]+)\\}/', '([^/]+)', $route['path']) . "$#";
if (preg_match($pattern, $uri, $matches)) {
array_shift($matches);
return $this->callHandler($route['handler'], $matches);
}
}


// 404 simples
http_response_code(404);
echo "Página não encontrada";
}


protected function callHandler($handler, $params = [])
{
list($controllerName, $method) = explode('@', $handler);
$controllerClass = "app\\Controllers\\" . $controllerName;
require_once __DIR__ . '/../Controllers/' . $controllerName . '.php';
$controller = new $controllerClass();
return call_user_func_array([$controller, $method], $params);
}
}