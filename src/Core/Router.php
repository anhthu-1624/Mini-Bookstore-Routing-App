<?php

declare(strict_types=1);

namespace App\Core;

use App\Support\Response;

class Router
{
    private array $routes = [];

    // ── HTTP verbs ────────────────────────────────────────────────
    public function get(string $path, array $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function put(string $path, array $handler): void
    {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete(string $path, array $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    public function patch(string $path, array $handler): void
    {
        $this->addRoute('PATCH', $path, $handler);
    }

    // ── Dispatch ──────────────────────────────────────────────────
    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        $path   = $this->normalizePath($path);

        // 1. Static match
        if (isset($this->routes[$method][$path])) {
            $this->callHandler($this->routes[$method][$path]['handler'], []);
            return;
        }

        // 2. Dynamic match — {id}, {slug}, v.v.
        foreach ($this->routes[$method] ?? [] as $routePath => $route) {
            $params = $this->matchDynamic($routePath, $path);

            if ($params !== null) {
                $this->callHandler($route['handler'], $params);
                return;
            }
        }

        // 3. Path tồn tại nhưng sai method → 405
        $allowedMethods = $this->getAllowedMethodsForPath($path);

        if (!empty($allowedMethods)) {
            Response::methodNotAllowed($allowedMethods);
        }

        Response::notFound();
    }

    // ── Internals ─────────────────────────────────────────────────
    private function addRoute(string $method, string $path, array $handler): void
    {
        $this->routes[$method][$this->normalizePath($path)] = [
            'handler' => $handler,
        ];
    }

    /**
     * So khớp dynamic route. VD: /books/{id} vs /books/3
     * Trả về mảng params nếu khớp, null nếu không.
     */
    private function matchDynamic(string $routePath, string $requestPath): ?array
    {
        $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $routePath);
        $pattern = '#^' . $pattern . '$#';

        if (!preg_match($pattern, $requestPath, $matches)) {
            return null;
        }

        return array_filter(
            $matches,
            fn($key) => !is_int($key),
            ARRAY_FILTER_USE_KEY
        );
    }

    private function callHandler(array $handler, array $params): void
    {
        [$controllerClass, $action] = $handler;

        if (!class_exists($controllerClass)) {
            Response::notFound('Controller not found: ' . $controllerClass);
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            Response::notFound('Action not found: ' . $action);
        }

        $controller->$action(...array_values($params));
    }

    private function getAllowedMethodsForPath(string $path): array
    {
        $allowed = [];

        foreach ($this->routes as $method => $routes) {
            if (isset($routes[$path])) {
                $allowed[] = $method;
                continue;
            }

            foreach ($routes as $routePath => $_) {
                if ($this->matchDynamic($routePath, $path) !== null) {
                    $allowed[] = $method;
                    break;
                }
            }
        }

        return $allowed;
    }

    private function normalizePath(string $path): string
    {
        $path = parse_url($path, PHP_URL_PATH) ?: '/';

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $path;
    }
}