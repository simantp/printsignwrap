<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Page;
use App\Models\Media;
use App\Models\Message;

class AdminController extends Controller
{
    // GET: Admin Login Page
    public function login(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('admin/dashboard');
        }
        $this->render('admin/login');
    }

    // POST: Auth Login Verification
    public function auth(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $user = User::authenticate($username, $password);

        if ($user) {
            Session::login($user['id'], $user['username'], $user['role_id']);
            $this->redirect('admin/dashboard');
        } else {
            $this->render('admin/login', ['error' => 'Incorrect password or username. Please try again.']);
        }
    }

    // GET: Logout
    public function logout(): void
    {
        Session::logout();
        $this->redirect('admin');
    }

    // GET: Admin Dashboard View
    public function dashboard(): void
    {
        Session::requireLogin();

        $products = Product::getAll();
        $categories = Category::getAll();
        $media = Media::getAll();
        
        // Count unread messages
        $allMessages = Message::getAll();
        $unreadMessagesCount = count(array_filter($allMessages, function($m) {
            return $m['status'] === 'unread';
        }));

        $recentProducts = array_slice($products, 0, 5);

        $this->render('admin/dashboard', [
            'totalProducts' => count($products),
            'totalCategories' => count($categories),
            'totalMedia' => count($media),
            'unreadMessages' => $unreadMessagesCount,
            'recentProducts' => $recentProducts
        ]);
    }

    // GET & POST: Products Manager (CRUD)
    public function products(): void
    {
        Session::requireLogin();

        $categories = Category::getAll();
        
        // Handle Ajax Product details fetch
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get') {
            $id = $_GET['id'] ?? '';
            $prod = Product::get($id);
            if ($prod) {
                $this->json($prod);
            } else {
                $this->json(['error' => 'Product not found'], 404);
            }
            return;
        }

        // Handle POST Create/Update CRUD
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['csrf_token'] ?? '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->json(['error' => 'Security token check failed (CSRF check).'], 403);
                return;
            }

            $action = $_POST['action'] ?? 'save';

            if ($action === 'delete') {
                $id = $_POST['id'] ?? '';
                $success = Product::delete($id);
                $this->json(['success' => $success]);
                return;
            }

            if ($action === 'duplicate') {
                $id = $_POST['id'] ?? '';
                $original = Product::get($id);
                if ($original) {
                    $copy = $original;
                    $copy['id'] = $original['id'] . '-copy';
                    $copy['name'] = $original['name'] . ' (Copy)';
                    $copy['sku'] = $original['sku'] . '-COPY';
                    $copy['active'] = 0; // Draft state for duplicated copies

                    // Ensure unique ID slug
                    $num = 1;
                    while (Product::get($copy['id'])) {
                        $copy['id'] = $original['id'] . '-copy-' . $num;
                        $num++;
                    }

                    $success = Product::save($copy);
                    $this->json(['success' => $success]);
                } else {
                    $this->json(['error' => 'Original product not found'], 404);
                }
                return;
            }

            // Save Product
            $name = $this->sanitizeString($_POST['name'] ?? '');
            $slug = $this->sanitizeString($_POST['slug'] ?? '');
            if (empty($slug)) $slug = strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '', str_replace(' ', '-', $name)));
            
            $editId = $_POST['edit_id'] ?? '';

            // Handle direct product image upload if submitted
            $imagePath = $this->sanitizeString($_POST['image'] ?? '');
            if (isset($_FILES['product_upload_image']) && $_FILES['product_upload_image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['product_upload_image'];
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml'];
                if (in_array($file['type'], $allowedTypes)) {
                    if ($file['size'] <= 2 * 1024 * 1024) {
                        $productName = $_POST['name'] ?? '';
                        if (!empty($productName)) {
                            $slugged = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $productName));
                            $slugged = trim($slugged, '-');
                            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                            $cleanName = $slugged . '-' . time() . '.' . $ext;
                            $mediaId = $slugged . '-' . time();
                        } else {
                            $cleanName = strtolower(preg_replace('/[^a-zA-Z0-9\._-]/', '-', $file['name']));
                            $mediaId = str_replace(['.png', '.jpg', '.jpeg', '.gif', '.svg'], '', $cleanName);
                        }
                        
                        $targetDir = dirname(dirname(__DIR__));
                        if (file_exists($targetDir . '/uploads')) {
                            $uploadDir = $targetDir . '/uploads/';
                        } elseif (file_exists($targetDir . '/public/uploads')) {
                            $uploadDir = $targetDir . '/public/uploads/';
                        } else {
                            $uploadDir = file_exists($targetDir . '/public') ? $targetDir . '/public/uploads/' : $targetDir . '/uploads/';
                            if (!file_exists($uploadDir)) {
                                mkdir($uploadDir, 0755, true);
                            }
                        }
                        $uploadPath = $uploadDir . $cleanName;
                        
                        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                            if ($file['type'] === 'image/jpeg' || $file['type'] === 'image/png') {
                                $this->compressImage($uploadPath, $file['type']);
                            }
                            
                            // Register in Media model
                            $mediaData = [
                                'id' => $mediaId,
                                'filename' => $file['name'],
                                'filepath' => 'public/uploads/' . $cleanName,
                                'file_size' => filesize($uploadPath),
                                'file_type' => $file['type']
                            ];
                            Media::save($mediaData);
                            
                            $imagePath = 'public/uploads/' . $cleanName;
                        }
                    } else {
                        $this->json(['error' => 'Uploaded image exceeds 2MB limit.'], 400);
                        return;
                    }
                } else {
                    $this->json(['error' => 'Invalid image format. JPEGs, PNGs, and SVGs only.'], 400);
                    return;
                }
            }

            // Unique slug validation if new
            if (empty($editId) && Product::get($slug)) {
                $this->json(['error' => 'A product with this URL slug already exists.'], 400);
                return;
            }

            // Parse specs
            $specs = array_filter(array_map('trim', explode("\n", $_POST['specs'] ?? '')));

            // Parse technical table parameters
            $table = [];
            $tableText = $_POST['table'] ?? '';
            foreach (explode("\n", $tableText) as $line) {
                $parts = explode('|', $line, 2);
                if (count($parts) === 2) {
                    $table[trim($parts[0])] = trim($parts[1]);
                }
            }

            // Parse gallery images
            $gallery = array_filter(array_map('trim', explode(',', $_POST['gallery'] ?? '')));

            $sku = $this->sanitizeString($_POST['sku'] ?? '');
            if (empty($sku)) {
                if (!empty($editId)) {
                    $existingProd = Product::get($editId);
                    $sku = $existingProd['sku'] ?? '';
                }
                if (empty($sku)) {
                    $sku = 'SKU-' . time() . '-' . rand(100, 999);
                }
            }

            $product = [
                'id' => $slug,
                'name' => $name,
                'sku' => $sku,
                'category_id' => $this->sanitizeString($_POST['category_id'] ?? ''),
                'stock' => (int)($_POST['stock'] ?? 0),
                'price' => $this->sanitizeString($_POST['price'] ?? ''),
                'sale_price' => $this->sanitizeString($_POST['sale_price'] ?? ''),
                'summary' => $this->sanitizeString($_POST['summary'] ?? ''),
                'description' => strip_tags(trim($_POST['description'] ?? ''), '<p><ul><li><strong><b><i><br><ol>'),
                'image' => $imagePath,
                'gallery' => $gallery,
                'specs' => $specs,
                'table' => $table,
                'active' => isset($_POST['active']) ? (int)$_POST['active'] : 1,
                'featured' => isset($_POST['featured']) ? (int)$_POST['featured'] : 0,
                'new' => isset($_POST['new']) ? (int)$_POST['new'] : 0,
                'bestseller' => isset($_POST['bestseller']) ? (int)$_POST['bestseller'] : 0
            ];

            // If slug changed, delete original and insert copy
            if (!empty($editId) && $editId !== $slug) {
                Product::delete($editId);
            }

            $success = Product::save($product);
            $this->json(['success' => $success]);
            return;
        }

        // Standard GET: Render table view with pagination (25 products per page)
        $limit = 25;
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $offset = ($page - 1) * $limit;

        $totalProducts = Product::getCount();
        $totalPages = max(1, ceil($totalProducts / $limit));

        $products = Product::getAll([
            'limit' => $limit,
            'offset' => $offset
        ]);

        $this->render('admin/products', [
            'products' => $products,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts
        ]);
    }

    // GET & POST: Categories Manager
    public function categories(): void
    {
        Session::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['csrf_token'] ?? '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->json(['error' => 'Security token check failed.'], 403);
                return;
            }

            $action = $_POST['action'] ?? 'save';

            if ($action === 'delete') {
                $id = $_POST['id'] ?? '';
                $success = Category::delete($id);
                $this->json(['success' => $success]);
                return;
            }

            // Save Category
            $name = $this->sanitizeString($_POST['name'] ?? '');
            $slug = $this->sanitizeString($_POST['slug'] ?? '');
            if (empty($slug)) $slug = strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '', str_replace(' ', '-', $name)));
            
            $editId = $_POST['edit_id'] ?? '';

            if (empty($editId) && Category::get($slug)) {
                $this->json(['error' => 'A category with this URL slug already exists.'], 400);
                return;
            }

            $category = [
                'id' => $slug,
                'name' => $name,
                'parent_id' => $this->sanitizeString($_POST['parent_id'] ?? ''),
                'description' => $this->sanitizeString($_POST['description'] ?? ''),
                'display_order' => (int)($_POST['display_order'] ?? 0),
                'active' => isset($_POST['active']) ? (int)$_POST['active'] : 1
            ];

            if (!empty($editId) && $editId !== $slug) {
                Category::delete($editId);
            }

            $success = Category::save($category);
            $this->json(['success' => $success]);
            return;
        }

        $categories = Category::getAll();
        $this->render('admin/categories', [
            'categories' => $categories
        ]);
    }

    // GET & POST: Media Library Manager (File uploads)
    public function media(): void
    {
        Session::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? 'upload';

            // CSRF check
            $csrfToken = $_POST['csrf_token'] ?? '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->json(['error' => 'CSRF Token validation failed.'], 403);
                return;
            }

            if ($action === 'delete') {
                $id = $_POST['id'] ?? '';
                $success = Media::delete($id);
                $this->json(['success' => $success]);
                return;
            }

            // Handle file upload
            if (isset($_FILES['file'])) {
                $file = $_FILES['file'];
                
                // Allow only images
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml'];
                if (!in_array($file['type'], $allowedTypes)) {
                    $this->json(['error' => 'Invalid file format. Upload JPEGs, PNGs, or SVGs only.'], 400);
                    return;
                }

                // File size cap (2MB)
                if ($file['size'] > 2 * 1024 * 1024) {
                    $this->json(['error' => 'File size exceeds 2MB limit.'], 400);
                    return;
                }

                // Setup clean name
                $cleanName = strtolower(preg_replace('/[^a-zA-Z0-9\._-]/', '-', $file['name']));
                $id = str_replace(['.png', '.jpg', '.jpeg', '.gif', '.svg'], '', $cleanName);
                
                $targetDir = dirname(dirname(__DIR__));
                if (file_exists($targetDir . '/uploads')) {
                    $uploadDir = $targetDir . '/uploads/';
                } elseif (file_exists($targetDir . '/public/uploads')) {
                    $uploadDir = $targetDir . '/public/uploads/';
                } else {
                    $uploadDir = file_exists($targetDir . '/public') ? $targetDir . '/public/uploads/' : $targetDir . '/uploads/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                }
                $uploadPath = $uploadDir . $cleanName;

                // Move file
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    // Try GD library compression for PNG/JPEG
                    if ($file['type'] === 'image/jpeg' || $file['type'] === 'image/png') {
                        $this->compressImage($uploadPath, $file['type']);
                    }

                    // Save to DB
                    $mediaData = [
                        'id' => $id,
                        'filename' => $file['name'],
                        'filepath' => 'public/uploads/' . $cleanName,
                        'file_size' => filesize($uploadPath),
                        'file_type' => $file['type']
                    ];
                    
                    Media::save($mediaData);
                    $this->json(['success' => true, 'media' => $mediaData]);
                } else {
                    $this->json(['error' => 'Failed to save file on server.'], 500);
                }
                return;
            }

            $this->json(['error' => 'No files submitted'], 400);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'list') {
            $this->json(Media::getAll());
            return;
        }

        $media = Media::getAll();
        $this->render('admin/media', [
            'media' => $media
        ]);
    }

    // Helper: Local PHP GD compression for uploaded files
    private function compressImage(string $path, string $mime): void
    {
        if (!function_exists('imagecreatefromjpeg') && !function_exists('imagecreatefrompng')) {
            return; // GD library is not enabled
        }

        list($width, $height) = getimagesize($path);
        $maxDim = 1200; // Capping resolution dimension

        if ($width > $maxDim || $height > $maxDim) {
            // Calculate scale
            if ($width > $height) {
                $newHeight = round(($height * $maxDim) / $width);
                $newWidth = $maxDim;
            } else {
                $newWidth = round(($width * $maxDim) / $height);
                $newHeight = $maxDim;
            }

            // Resize image
            $dst = imagecreatetruecolor($newWidth, $newHeight);
            
            if ($mime === 'image/jpeg') {
                $src = imagecreatefromjpeg($path);
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagejpeg($dst, $path, 80); // Compress quality 80%
            } elseif ($mime === 'image/png') {
                $src = imagecreatefrompng($path);
                // Keep transparencies
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagepng($dst, $path, 7); // Compression factor 7
            }
            
            imagedestroy($dst);
            imagedestroy($src);
        }
    }

    // GET & POST: CMS Pages Content Editor
    public function pages(): void
    {
        Session::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['csrf_token'] ?? '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->json(['error' => 'CSRF Security check failed.'], 403);
                return;
            }

            // Handle page file uploads (promo image + service hub hero images)
            $fileUploads = [
                'promo_upload_image' => ['page' => 'home', 'key' => 'promoImage', 'prefix' => 'promo-image-'],
                'hero_upload_vehicle_wraps' => ['page' => 'vehicle_wraps', 'key' => 'heroImage', 'prefix' => 'hero-wraps-'],
                'hero_upload_signage' => ['page' => 'signage', 'key' => 'heroImage', 'prefix' => 'hero-signage-'],
                'hero_upload_digital_printing' => ['page' => 'digital_printing', 'key' => 'heroImage', 'prefix' => 'hero-print-'],
                'hero_upload_print_display' => ['page' => 'print_display', 'key' => 'heroImage', 'prefix' => 'hero-display-']
            ];

            foreach ($fileUploads as $fileInput => $info) {
                if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES[$fileInput];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    if (in_array($ext, $allowed)) {
                        $cleanName = $info['prefix'] . time() . '-' . mt_rand(100, 999) . '.' . $ext;
                        $targetDir = dirname(dirname(__DIR__));
                        
                        if (file_exists($targetDir . '/uploads')) {
                            $uploadDir = $targetDir . '/uploads/';
                        } elseif (file_exists($targetDir . '/public/uploads')) {
                            $uploadDir = $targetDir . '/public/uploads/';
                        } else {
                            $uploadDir = file_exists($targetDir . '/public') ? $targetDir . '/public/uploads/' : $targetDir . '/uploads/';
                        }
                        if (!file_exists($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }
                        $uploadPath = $uploadDir . $cleanName;
                        
                        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                            $this->compressImage($uploadPath, $file['type']);
                            $mediaId = $info['prefix'] . time();
                            Media::save([
                                'id' => $mediaId,
                                'filename' => $file['name'],
                                'filepath' => 'public/uploads/' . $cleanName,
                                'file_size' => filesize($uploadPath),
                                'file_type' => $file['type']
                            ]);
                            $_POST['pages'][$info['page']]['extra'][$info['key']] = 'public/uploads/' . $cleanName;
                        }
                    }
                }
            }

            // Save all submitted page structures
            $pagesData = $_POST['pages'] ?? [];
            foreach ($pagesData as $pageId => $data) {
                $title = $this->sanitizeString($data['title'] ?? '');
                $badge = $this->sanitizeString($data['badge'] ?? '');
                $description = $this->sanitizeString($data['description'] ?? '');
                $seoTitle = $this->sanitizeString($data['seo_title'] ?? '');
                $seoDesc = $this->sanitizeString($data['seo_desc'] ?? '');
                $seoKeywords = $this->sanitizeString($data['seo_keywords'] ?? '');
                $extra = $data['extra'] ?? [];

                Page::savePage($pageId, $title, $badge, $description, $extra, $seoTitle, $seoDesc, $seoKeywords);
            }

            $this->json(['success' => true]);
            return;
        }

        $home = Page::getHomeConfig();
        $about = Page::getAboutConfig();
        $contact = Page::getContactConfig();
        $global = Page::getGlobalConfig();
        $productsPage = Page::getFaqConfig();
        $pageVehicleWraps = Page::getVehicleWrapsConfig();
        $pageSignage = Page::getSignageConfig();
        $pageDigitalPrinting = Page::getDigitalPrintingConfig();
        $pagePrintDisplay = Page::getPrintDisplayConfig();

        $this->render('admin/pages', [
            'home' => $home,
            'about' => $about,
            'contact' => $contact,
            'global' => $global,
            'productsPage' => $productsPage,
            'pageVehicleWraps' => $pageVehicleWraps,
            'pageSignage' => $pageSignage,
            'pageDigitalPrinting' => $pageDigitalPrinting,
            'pagePrintDisplay' => $pagePrintDisplay
        ]);
    }

    // GET & POST: System Settings
    public function settings(): void
    {
        Session::requireLogin();

        $db = \App\Core\Database::getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['csrf_token'] ?? '';
            if (!Session::validateCsrfToken($csrfToken)) {
                $this->json(['error' => 'CSRF Check failed.'], 403);
                return;
            }

            $action = $_POST['action'] ?? 'settings';

            if ($action === 'password') {
                $currentPwd = $_POST['current_password'] ?? '';
                $newPwd = $_POST['new_password'] ?? '';

                // Auth verify
                $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = :id LIMIT 1");
                $stmt->execute(['id' => $_SESSION['user_id']]);
                $user = $stmt->fetch();

                if ($user && password_verify($currentPwd, $user['password_hash'])) {
                    User::updatePassword($_SESSION['user_id'], $newPwd);
                    $this->json(['success' => true]);
                } else {
                    $this->json(['error' => 'Current password entered is incorrect.'], 400);
                }
                return;
            }

            if ($action === 'robots') {
                $content = $_POST['robots_txt'] ?? '';
                $stmt = $db->prepare("
                    INSERT INTO settings (setting_key, setting_value) 
                    VALUES ('robots', :content) 
                    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
                ");
                $success = $stmt->execute(['content' => $content]);
                $this->json(['success' => $success]);
                return;
            }
        }

        // Get robots
        $stmtRobots = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = 'robots' LIMIT 1");
        $stmtRobots->execute();
        $robotsSetting = $stmtRobots->fetch();
        $robotsContent = $robotsSetting ? $robotsSetting['setting_value'] : "User-agent: *\nAllow: /";

        $this->render('admin/settings', [
            'robots' => $robotsContent
        ]);
    }

    // GET: XML Sitemap builder
    public function sitemap(): void
    {
        $products = Product::getAll(['active' => 1]);
        $categories = Category::getAll();
        
        $baseUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost:8080', '/');

        header("Content-Type: application/xml; charset=utf-8");
        
        echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;
        
        // Static Core pages
        $pages = [
            ['loc' => '', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => '/products', 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => '/about', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => '/contact', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        foreach ($pages as $p) {
            echo '  <url>' . PHP_EOL;
            echo '    <loc>' . $baseUrl . $p['loc'] . '</loc>' . PHP_EOL;
            echo '    <changefreq>' . $p['changefreq'] . '</changefreq>' . PHP_EOL;
            echo '    <priority>' . $p['priority'] . '</priority>' . PHP_EOL;
            echo '  </url>' . PHP_EOL;
        }

        // Categories
        foreach ($categories as $cat) {
            if ($cat['active']) {
                echo '  <url>' . PHP_EOL;
                echo '    <loc>' . $baseUrl . '/products?category=' . urlencode($cat['id']) . '</loc>' . PHP_EOL;
                echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
                echo '    <priority>0.7</priority>' . PHP_EOL;
                echo '  </url>' . PHP_EOL;
            }
        }

        // Products
        foreach ($products as $prod) {
            echo '  <url>' . PHP_EOL;
            echo '    <loc>' . $baseUrl . '/product/' . $prod['id'] . '</loc>' . PHP_EOL;
            echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
            echo '    <priority>0.8</priority>' . PHP_EOL;
            echo '  </url>' . PHP_EOL;
        }

        echo '</urlset>';
        exit;
    }

    // Inquiries management handler
    public function inquiries(): void
    {
        Session::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $id = (int)($_POST['id'] ?? 0);

            if ($action === 'delete' && $id > 0) {
                $db = \App\Core\Database::getConnection();
                $stmt = $db->prepare("DELETE FROM contact_messages WHERE id = :id");
                $success = $stmt->execute(['id' => $id]);
                $this->json(['success' => $success]);
                return;
            }

            if ($action === 'toggle_status' && $id > 0) {
                $currentStatus = $_POST['status'] ?? 'read';
                $newStatus = $currentStatus === 'unread' ? 'read' : 'unread';
                $success = \App\Models\Message::updateStatus($id, $newStatus);
                $this->json(['success' => $success, 'new_status' => $newStatus]);
                return;
            }

            $this->json(['error' => 'Invalid action'], 400);
            return;
        }

        $inquiries = \App\Models\Message::getAll();

        $this->render('admin/inquiries', [
            'activeTab' => 'inquiries',
            'inquiries' => $inquiries
        ]);
    }

    // POST: AI Product Importer via Link
    public function aiImport(): void
    {
        Session::requireLogin();

        $url = trim($_POST['url'] ?? '');
        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            $this->json(['error' => 'Please provide a valid product URL link.'], 400);
            return;
        }

        // 1. Scrape webpage text
        $scrapedText = $this->scrapeWebpage($url);
        if (empty($scrapedText)) {
            $this->json(['error' => 'Failed to retrieve text content from the provided URL.'], 400);
            return;
        }

        // 2. Fetch Gemini API Key
        $apiKey = $_ENV['GEMINI_API_KEY'] ?? '';
        if (empty($apiKey)) {
            $this->json(['error' => 'Google Gemini API Key is not configured in your .env file.'], 500);
            return;
        }

        // 3. Make Gemini API Request
        $promptText = "You are a professional signage and printing catalog manager. Analyze the following webpage text content of a product. Extract the product details and generate:
1. 'name': A clean, copyright-free, professional product title suitable for PrintSignWrap (e.g. 'LED Neon Sign', 'Illuminated Light Box Sign', etc.). Do not include price details or generic words like 'Custom' or 'custom' in the name; it should be just the specific product name.
2. 'description': An SEO-optimized product description in clean HTML format. Use only <p>, <strong>, <ul>, and <li> tags. Follow this EXACT template format, substituting details according to the specific product type:
   - Paragraph 1: Start with a question: 'Looking for [Product Name] in Sydney (or Australia)? We create premium [Product Name], [personalised/custom synonyms], [related product category/type], and [related setups] for businesses, events, weddings, cafés, restaurants, offices, and homes.' (Adapt details and terms naturally matching the product).
   - Paragraph 2: 'Choose from custom [customisation options, e.g. lettering, logos, colours, shapes, layouts] tailored to your needs. Our [product type] feature [key feature 1], [key feature 2], [key feature 3], and [key feature 4] designed to make a lasting impression.' (Adapt customisations and key features based on the product type).
   - Paragraph 3: 'Contact us today for [Product Name] in Sydney (or Australia) and bring your idea to life.'
   - Paragraph 4: A section header '<strong>Key features:</strong>' followed by a <ul> list containing exactly 4-5 high-impact bullet points outlining key features, using SEO-packed keywords related to the product type.
3. 'image_prompt': A highly detailed prompt for an AI image generator to create a professional catalog product photo. Research the typical shape, material textures, and commercial catalog settings for this product type. Describe a clean, realistic scene: e.g. 'A professional catalog photo of a [Product Name] mounted on a clean contemporary brick or studio wall, glowing with vibrant light, soft ambient illumination, realistic textures of acrylic/metal, high-detail commercial photography, no text overlays on the image, no watermark, 8k resolution.'

Return ONLY a valid JSON object matching this schema. Do not wrap in markdown tags:
{
  \"name\": \"string\",
  \"description\": \"string\",
  \"image_prompt\": \"string\"
}

Scraped webpage text content:
" . $scrapedText;

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $promptText]
                    ]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json'
            ]
        ];

        $models = ['gemini-3.7-flash', 'gemini-3.6-flash', 'gemini-3.5-flash', 'gemini-3.5-flash-lite'];
        $lastError = 'Failed to connect to Google Gemini API.';
        $rawText = '';

        foreach ($models as $modelName) {
            $geminiUrl = "https://generativelanguage.googleapis.com/v1/models/" . $modelName . ":generateContent?key=" . $apiKey;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $geminiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $response = curl_exec($ch);
            curl_close($ch);

            if (!$response) {
                $lastError = 'Failed to connect to Google Gemini API for model ' . $modelName;
                continue;
            }

            $resData = json_decode($response, true);
            if (isset($resData['error'])) {
                $lastError = 'Gemini API Error (' . $modelName . '): ' . ($resData['error']['message'] ?? 'Unknown error');
                continue;
            }

            $rawText = $resData['candidates'][0]['content']['parts'][0]['text'] ?? '';
            if (!empty($rawText)) {
                break;
            } else {
                $lastError = 'Gemini API did not return structured text content for ' . $modelName;
            }
        }

        if (empty($rawText)) {
            $this->json(['error' => $lastError], 500);
            return;
        }

        $result = json_decode($rawText, true);
        if (!$result || empty($result['name'])) {
            $this->json(['error' => 'AI failed to generate a valid product structure.'], 500);
            return;
        }

        // 4. Generate Image via Pollinations AI
        $imagePath = '';
        if (!empty($result['image_prompt'])) {
            $promptEncoded = urlencode($result['image_prompt'] . ", photorealistic, studio product photo, no text overlays, clean background");
            $pollUrl = "https://image.pollinations.ai/prompt/" . $promptEncoded . "?width=800&height=800&nologo=true&seed=" . rand(1, 9999);

            $chImg = curl_init();
            curl_setopt($chImg, CURLOPT_URL, $pollUrl);
            curl_setopt($chImg, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($chImg, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($chImg, CURLOPT_TIMEOUT, 30);
            $imageData = curl_exec($chImg);
            curl_close($chImg);

            if (!empty($imageData)) {
                $slugged = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $result['name']));
                $slugged = trim($slugged, '-');
                $seoFilename = $slugged . '-' . time() . '.jpg';
                
                $targetDir = dirname(dirname(__DIR__));
                if (file_exists($targetDir . '/public/uploads')) {
                    $uploadDir = $targetDir . '/public/uploads/';
                } else {
                    $uploadDir = $targetDir . '/uploads/';
                }
                
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $uploadPath = $uploadDir . $seoFilename;
                file_put_contents($uploadPath, $imageData);

                // Register in Media Library database
                $mediaId = $slugged . '-' . time();
                Media::save([
                    'id' => $mediaId,
                    'filename' => $seoFilename,
                    'filepath' => 'public/uploads/' . $seoFilename,
                    'file_size' => strlen($imageData),
                    'file_type' => 'image/jpeg'
                ]);

                $imagePath = 'public/uploads/' . $seoFilename;
            }
        }

        $this->json([
            'success' => true,
            'name' => $result['name'],
            'description' => $result['description'],
            'image_path' => $imagePath
        ]);
    }

    // Scrape URL and extract text helper
    private function scrapeWebpage(string $url): string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
        $html = curl_exec($ch);
        curl_close($ch);

        if (!$html) {
            return '';
        }

        // Clean styles, scripts, and markup
        $cleanText = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $html);
        $cleanText = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', "", $cleanText);
        $cleanText = strip_tags($cleanText);
        $cleanText = preg_replace('/\s+/', ' ', $cleanText);

        return mb_strimwidth(trim($cleanText), 0, 8000, "...");
    }
}
