<?php
namespace App\Core;

class Router
{
    private $routes = [];

    public function add(string $method, string $path, string $handler): void
    {
        // Convert route wildcard like {slug} into named regex group
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_\-]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        // Strip query string
        $path = parse_url($uri, PHP_URL_PATH);
        
        // Remove trailing slash for consistency (unless it's just '/')
        if ($path !== '/' && substr($path, -1) === '/') {
            $path = rtrim($path, '/');
        }

        foreach ($this->routes as $route) {
            if (($route['method'] === $method || ($method === 'HEAD' && $route['method'] === 'GET')) && preg_match($route['pattern'], $path, $matches)) {
                // Extract only named parameters
                $params = array_filter($matches, function ($key) {
                    return is_string($key);
                }, ARRAY_FILTER_USE_KEY);

                list($controllerClass, $action) = explode('@', $route['handler']);
                $controllerNamespace = "App\\Controllers\\" . $controllerClass;

                if (class_exists($controllerNamespace)) {
                    $controller = new $controllerNamespace();
                    if (method_exists($controller, $action)) {
                        call_user_func_array([$controller, $action], [$params]);
                        return;
                    }
                }
                
                $this->sendNotFound();
                return;
            }
        }

        $this->sendNotFound();
    }

    private function sendNotFound(): void
    {
        http_response_code(404);
        
        $appUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost:8080', '/');
        $route = function(string $path) use ($appUrl) {
            return $appUrl . '/' . ltrim($path, '/');
        };
        $escape = function(string $str) {
            return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
        };

        // Render custom 404 view if available
        $viewPath = dirname(__DIR__) . '/Views/404.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "<h1>404 Not Found</h1>";
            echo "<p>The page you are looking for does not exist.</p>";
        }
        exit;
    }
}
