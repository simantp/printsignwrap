<?php
namespace App\Core;

abstract class Controller
{
    // Render a View template
    protected function render(string $view, array $data = []): void
    {
        // Extract data keys as variables in the template scope
        extract($data);

        // Escape helper for safe HTML output in templates
        $escape = function (string $value): string {
            return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        };

        // Custom route path helper
        $route = function (string $path) {
            $isLocal = ($_ENV['APP_ENV'] ?? 'local') === 'local';
            if ($isLocal && isset($_SERVER['HTTP_HOST'])) {
                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $host = $_SERVER['HTTP_HOST'];
                $envUrl = $_ENV['APP_URL'] ?? '';
                $subDir = '';
                if (!empty($envUrl)) {
                    $parsed = parse_url($envUrl);
                    if (!empty($parsed['path'])) {
                        $subDir = rtrim($parsed['path'], '/');
                    }
                }
                $baseUrl = $protocol . '://' . $host . $subDir;
            } else {
                $baseUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost:8080', '/');
            }
            $cleanPath = ltrim($path, '/');
            if (strpos($cleanPath, 'public/') === 0) {
                $cleanPath = substr($cleanPath, 7);
            }
            return $baseUrl . '/' . $cleanPath;
        };

        // Check if minified assets should be loaded (production mode)
        $isProd = ($_ENV['APP_ENV'] ?? 'production') === 'production';
        $cssFile = $isProd ? 'assets/css/style.min.css' : 'assets/css/style.css';
        $appJsFile = $isProd ? 'assets/js/app.min.js' : 'assets/js/app.js';
        $adminCssFile = $isProd ? 'assets/css/admin.min.css' : 'assets/css/admin.css';
        $adminJsFile = $isProd ? 'assets/js/admin_products.min.js' : 'assets/js/admin_products.js';

        // Load Global CMS Data (footer description, contact info) for layout
        $global = \App\Models\Page::getGlobalConfig();
        $contact = \App\Models\Page::getContactConfig();

        $viewFile = dirname(__DIR__) . '/Views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            throw new \RuntimeException(sprintf('View template %s not found', $viewFile));
        }
    }

    // JSON response helper
    protected function json(array $data, int $statusCode = 200): void
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    // Redirect helper
    protected function redirect(string $url, int $statusCode = 302): void
    {
        $baseUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost:8080', '/');
        $target = (strpos($url, 'http') === 0) ? $url : $baseUrl . '/' . ltrim($url, '/');
        http_response_code($statusCode);
        header('Location: ' . $target);
        exit;
    }

    // Sanitize string input
    protected function sanitizeString(string $input): string
    {
        return strip_tags(trim($input));
    }

    // Sanitize and validate email
    protected function validateEmail(string $email): ?string
    {
        $cleaned = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
        if (filter_var($cleaned, FILTER_VALIDATE_EMAIL)) {
            return $cleaned;
        }
        return null;
    }
}
