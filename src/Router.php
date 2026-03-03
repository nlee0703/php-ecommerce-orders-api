<?php
declare(strict_types=1);

namespace App;

final class Router {
    /** @var array<int, array{method:string, pattern:string, handler:mixed}> */
    private array $routes = [];

    public function get(string $path, $handler): void { $this->add('GET', $path, $handler); }
    public function post(string $path, $handler): void { $this->add('POST', $path, $handler); }
    public function patch(string $path, $handler): void { $this->add('PATCH', $path, $handler); }
    public function delete(string $path, $handler): void { $this->add('DELETE', $path, $handler); }

    private function add(string $method, string $path, $handler): void {
        // Convert simple route regex to full regex
        $pattern = '#^' . $path . '$#';
        $this->routes[] = ['method' => $method, 'pattern' => $pattern, 'handler' => $handler];
    }

    public function dispatch(string $method, string $uri): void {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        foreach ($this->routes as $r) {
            if ($r['method'] !== $method) continue;
            if (preg_match($r['pattern'], $path, $matches)) {
                array_shift($matches);
                $this->invoke($r['handler'], $matches);
                return;
            }
        }
        json_response(['error' => 'Not Found', 'path' => $path], 404);
    }

    private function invoke($handler, array $args): void {
        if (is_callable($handler)) {
            $result = $handler(...$args);
            json_response($result, 200);
        }

        if (is_string($handler) && strpos($handler, '@') !== false) {
            [$class, $method] = explode('@', $handler, 2);
            if (!class_exists($class) || !method_exists($class, $method)) {
                json_response(['error' => 'Handler not found'], 500);
            }
            $controller = new $class();
            $result = $controller->$method(...$args);
            json_response($result, 200);
        }

        json_response(['error' => 'Invalid handler'], 500);
    }
}
