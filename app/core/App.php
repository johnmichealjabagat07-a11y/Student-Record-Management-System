<?php
declare(strict_types=1);

final class App
{
    public function run(): void
    {
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $requestPath = is_string($requestPath) ? rawurldecode($requestPath) : '/';
        $basePath = Config::basePath();

        if ($basePath !== '' && ($requestPath === $basePath || str_starts_with($requestPath, $basePath . '/'))) {
            $requestPath = substr($requestPath, strlen($basePath));
        }

        $path = '/' . trim($requestPath, '/');
        $path = $path === '/' ? '/' : rtrim($path, '/');
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        $routes = [
            ['~^/$~', ['GET'], Home::class, 'index'],
            ['~^/students$~', ['GET'], Students::class, 'index'],
            ['~^/students/create$~', ['GET', 'POST'], Students::class, 'create'],
            ['~^/students/update/([1-9][0-9]*)$~', ['GET', 'POST'], Students::class, 'update'],
            ['~^/students/delete/([1-9][0-9]*)$~', ['POST'], Students::class, 'delete'],
        ];

        foreach ($routes as [$pattern, $allowedMethods, $controllerClass, $action]) {
            if (preg_match($pattern, $path, $matches) !== 1) {
                continue;
            }

            if (!in_array($method, $allowedMethods, true)) {
                header('Allow: ' . implode(', ', $allowedMethods));
                http_response_code(405);
                echo 'Method Not Allowed';
                return;
            }

            $arguments = isset($matches[1]) ? [(int) $matches[1]] : [];
            $controller = new $controllerClass();
            $controller->{$action}(...$arguments);
            return;
        }

        http_response_code(404);
        echo 'Page not found';
    }
}
