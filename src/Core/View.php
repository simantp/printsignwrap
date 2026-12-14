<?php
namespace App\Core;

class View
{
    public static function render(string $view, array $data = []): void
    {
        extract($data);
        
        // Output escape helper
        $escape = function (?string $value): string {
            if ($value === null) return '';
            return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        };

        // URL path route builder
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

        $isProd = ($_ENV['APP_ENV'] ?? 'production') === 'production';
        $cssFile = $isProd ? 'assets/css/style.min.css' : 'assets/css/style.css';
        $appJsFile = $isProd ? 'assets/js/app.min.js' : 'assets/js/app.js';
        $adminCssFile = $isProd ? 'assets/css/admin.min.css' : 'assets/css/admin.css';
        $adminJsFile = $isProd ? 'assets/js/admin_products.min.js' : 'assets/js/admin_products.js';

        // Global templates configs
        $global = \App\Models\Page::getGlobalConfig();
        $contact = \App\Models\Page::getContactConfig();

        $viewFile = dirname(__DIR__) . '/Views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            http_response_code(500);
            echo "<h1>Template Error</h1><p>View template '{$view}' not found.</p>";
        }
    }
}
