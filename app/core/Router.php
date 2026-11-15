<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler, array $roles = []): void
    {
        $this->addRoute('GET', $path, $handler, $roles);
    }

    public function post(string $path, array $handler, array $roles = []): void
    {
        $this->addRoute('POST', $path, $handler, $roles);
    }

    private function addRoute(string $method, string $path, array $handler, array $roles): void
    {
        $normalized = '/' . trim($path, '/');
        $this->routes[$method][$normalized] = [
            'handler' => $handler,
            'roles'   => $roles
        ];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        // Remover BASE_URL si estamos bajo subcarpeta (ej. /SOCI en XAMPP)
        if (BASE_URL !== '' && str_starts_with($requestUri, BASE_URL)) {
            $requestUri = substr($requestUri, strlen(BASE_URL));
        }

        $path = '/' . trim((string)$requestUri, '/');

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            require APP_PATH . '/views/layouts/404.php';
            return;
        }

        $route = $this->routes[$method][$path];

        // Verificar control de acceso RBAC y vigencia de suscripción si la ruta requiere autenticación
        if (!empty($route['roles'])) {
            AuthMiddleware::authorize($route['roles']);
        }

        [$controllerClass, $action] = $route['handler'];
        $controller = new $controllerClass();
        $controller->$action();
    }
}
