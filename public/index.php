<?php
// Register custom PSR-4 autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $paths = [
        dirname(__DIR__) . '/src/',
        __DIR__ . '/src/'
    ];
    
    foreach ($paths as $base_dir) {
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

// Load Environment configurations
$envFile = '';
$pathsToCheck = [
    dirname(__DIR__) . '/.env',       // Standard parent folder
    __DIR__ . '/.env',                // Same folder as index.php
    dirname(dirname(__DIR__)) . '/.env' // Two levels up
];

foreach ($pathsToCheck as $path) {
    if (file_exists($path)) {
        $envFile = $path;
        break;
    }
}

if ($envFile) {
    $dotenv = new \App\Core\DotEnv($envFile);
    $dotenv->load();
} else {
    // If .env is missing, let's help the user set it up
    http_response_code(500);
    echo "<h1>Environment Configuration Error</h1>";
    echo "<p>Please copy the <strong>.env.example</strong> file to <strong>.env</strong> in your root directory and enter your database credentials.</p>";
    exit;
}

// Initialize secure session
\App\Core\Session::start();

// Setup Router & Match paths
$router = new \App\Core\Router();

// Public Frontend Routes
$router->add('GET', '/', 'HomeController@index');
$router->add('GET', '/about', 'HomeController@about');
$router->add('GET', '/contact', 'ContactController@index');
$router->add('POST', '/contact/submit', 'ContactController@submit');
$router->add('GET', '/products', 'ProductController@index');
$router->add('GET', '/product/{slug}', 'ProductController@details');

// High-Ranking SEO Service Hub Pages
$router->add('GET', '/vehicle-wraps-sydney', 'ProductController@vehicleWraps');
$router->add('GET', '/signage-sydney', 'ProductController@signage');
$router->add('GET', '/digital-printing-sydney', 'ProductController@digitalPrinting');
$router->add('GET', '/print-display-sydney', 'ProductController@printDisplay');

// Admin Panel CMS Backend Routes
$router->add('GET', '/admin', 'AdminController@login');
$router->add('POST', '/admin', 'AdminController@auth');
$router->add('GET', '/admin/logout', 'AdminController@logout');
$router->add('GET', '/admin/dashboard', 'AdminController@dashboard');
$router->add('GET', '/admin/products', 'AdminController@products');
$router->add('POST', '/admin/products', 'AdminController@products');
$router->add('GET', '/admin/categories', 'AdminController@categories');
$router->add('POST', '/admin/categories', 'AdminController@categories');
$router->add('GET', '/admin/media', 'AdminController@media');
$router->add('POST', '/admin/media', 'AdminController@media');
$router->add('GET', '/admin/pages', 'AdminController@pages');
$router->add('POST', '/admin/pages', 'AdminController@pages');
$router->add('GET', '/admin/settings', 'AdminController@settings');
$router->add('POST', '/admin/settings', 'AdminController@settings');
$router->add('GET', '/admin/inquiries', 'AdminController@inquiries');
$router->add('POST', '/admin/inquiries', 'AdminController@inquiries');
$router->add('POST', '/admin/products/ai-import', 'AdminController@aiImport');

// XML Sitemap crawler route
$router->add('GET', '/sitemap.xml', 'AdminController@sitemap');

// Dispatch request
if (php_sapi_name() === 'cli') {
    return;
}
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Subdirectory path normalizer
$appUrl = $_ENV['APP_URL'] ?? 'http://localhost:8080';
$appPath = parse_url($appUrl, PHP_URL_PATH);
if (!empty($appPath) && $appPath !== '/') {
    $appPath = '/' . trim($appPath, '/');
    if (strpos($requestUri, $appPath) === 0) {
        $requestUri = substr($requestUri, strlen($appPath));
    }
}
if (empty($requestUri)) {
    $requestUri = '/';
}

// Cache-Control headers optimization for SEO & Performance
if ($method === 'GET' && strpos($requestUri, '/admin') !== 0 && !\App\Core\Session::isLoggedIn()) {
    header('Cache-Control: public, max-age=1800, stale-while-revalidate=86400');
} else {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

$router->dispatch($method, $requestUri);
