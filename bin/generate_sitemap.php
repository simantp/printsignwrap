<?php
$baseDir = dirname(__DIR__);

spl_autoload_register(function ($class) use ($baseDir) {
    $prefix = 'App\\';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $baseDir . '/src/' . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

(new \App\Core\DotEnv($baseDir . '/.env'))->load();

$products = \App\Models\Product::getAll(['active' => 1]);
$categories = \App\Models\Category::getAll();

$baseUrl = 'https://printsignwrap.com.au';
$today = date('Y-m-d');

$xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . PHP_EOL;
$xml .= '        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . PHP_EOL;
$xml .= '        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . PHP_EOL;

// 1. Homepage & Core Hubs
$primaryUrls = [
    ['loc' => '/', 'changefreq' => 'daily', 'priority' => '1.0'],
    ['loc' => '/vehicle-wraps-sydney', 'changefreq' => 'weekly', 'priority' => '0.95'],
    ['loc' => '/signage-sydney', 'changefreq' => 'weekly', 'priority' => '0.95'],
    ['loc' => '/digital-printing-sydney', 'changefreq' => 'weekly', 'priority' => '0.95'],
    ['loc' => '/print-display-sydney', 'changefreq' => 'weekly', 'priority' => '0.95'],
    ['loc' => '/products', 'changefreq' => 'daily', 'priority' => '0.90'],
    ['loc' => '/about', 'changefreq' => 'monthly', 'priority' => '0.80'],
    ['loc' => '/contact', 'changefreq' => 'monthly', 'priority' => '0.80'],
];

foreach ($primaryUrls as $u) {
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . $baseUrl . $u['loc'] . "</loc>\n";
    $xml .= "    <lastmod>" . $today . "</lastmod>\n";
    $xml .= "    <changefreq>" . $u['changefreq'] . "</changefreq>\n";
    $xml .= "    <priority>" . $u['priority'] . "</priority>\n";
    $xml .= "  </url>\n";
}

// 2. Categories
foreach ($categories as $cat) {
    if ($cat['active']) {
        $catId = ($cat['id'] === 'digitl-printing') ? 'digital-printing' : $cat['id'];
        $xml .= "  <url>\n";
        $xml .= "    <loc>" . $baseUrl . "/products?category=" . urlencode($catId) . "</loc>\n";
        $xml .= "    <lastmod>" . $today . "</lastmod>\n";
        $xml .= "    <changefreq>weekly</changefreq>\n";
        $xml .= "    <priority>0.85</priority>\n";
        $xml .= "  </url>\n";
    }
}

// 3. Products
foreach ($products as $prod) {
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . $baseUrl . "/product/" . htmlspecialchars($prod['id']) . "</loc>\n";
    $xml .= "    <lastmod>" . (!empty($prod['updated_at']) ? date('Y-m-d', strtotime($prod['updated_at'])) : $today) . "</lastmod>\n";
    $xml .= "    <changefreq>weekly</changefreq>\n";
    $xml .= "    <priority>0.80</priority>\n";
    $xml .= "  </url>\n";
}

$xml .= '</urlset>' . PHP_EOL;

file_put_contents($baseDir . '/public/sitemap.xml', $xml);
echo "Sitemap generated successfully! Total URLs: " . (count($primaryUrls) + count($categories) + count($products)) . "\n";
