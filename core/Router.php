<?php
declare(strict_types=1);

/**
 * Router sederhana untuk rute statis dan dinamis (/koleksi/{id}).
 */
final class Router
{
    /** @var array<int, array{pattern: string, handler: callable}> */
    private array $routes = [];

    /** @var callable|null */
    private $notFoundHandler = null;

    public function get(string $path, callable $handler): void
    {
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $regex . '$#';
        $this->routes[] = [
            'pattern' => $pattern,
            'handler' => $handler,
        ];
    }

    public function setNotFound(callable $handler): void
    {
        $this->notFoundHandler = $handler;
    }

    public function dispatch(string $requestUri): void
    {
        $path = parse_url($requestUri, PHP_URL_PATH);
        $normalized = '/' . trim((string) $path, '/');
        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }

        foreach ($this->routes as $route) {
            if (preg_match($route['pattern'], $normalized, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = urldecode($value);
                    }
                }
                ($route['handler'])($params);
                return;
            }
        }

        $this->triggerNotFound();
    }

    public function triggerNotFound(): void
    {
        http_response_code(404);
        if ($this->notFoundHandler !== null) {
            ($this->notFoundHandler)();
            return;
        }
        echo '404 Not Found';
    }
}
