<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Render Products Catalog Range page
    public function index(): void
    {
        // 301 redirect legacy category typo to canonical URL
        if (isset($_GET['category']) && $_GET['category'] === 'digitl-printing') {
            $this->redirect('products?category=digital-printing', 301);
            return;
        }

        $categories = Category::getAll();
        
        // Fetch all active products
        $products = Product::getAll(['active' => 1]);
        $productsPage = \App\Models\Page::getPage('products');

        // Group products by category ID/Name for rendering
        $groupedProducts = [];
        foreach ($products as $prod) {
            $catId = $prod['category_id'] ?? 'uncategorized';
            $groupedProducts[$catId][] = $prod;
        }

        $this->render('catalog', [
            'categories' => $categories,
            'groupedProducts' => $groupedProducts,
            'productsPage' => $productsPage
        ]);
    }

    // Render Dynamic Product Details page using Slug
    public function details(array $params): void
    {
        $slug = $params['slug'] ?? '';
        
        if (empty($slug)) {
            $this->redirect('products');
        }

        $product = Product::get($slug);
        
        // If product doesn't exist or is inactive, show 404
        if (!$product || $product['active'] == 0) {
            http_response_code(404);
            $this->render('404');
            return;
        }

        // Fetch related products (same category, active, excluding current product)
        $related = Product::getRelated($product['id'], $product['category_id'] ?? '', 3);

        $this->render('details', [
            'product' => $product,
            'related' => $related
        ]);
    }

    // Helper to build standardized hub data from page config
    private function buildHubData(array $cfg, string $shortTitle, string $defaultHeroImg, string $defaultProductsHeading): array
    {
        $extra = $cfg['extra'] ?? [];
        
        $pillars = [];
        for ($i = 1; $i <= 4; $i++) {
            if (!empty($extra["pillar{$i}_title"])) {
                $pillars[] = [
                    'title' => $extra["pillar{$i}_title"],
                    'desc' => $extra["pillar{$i}_desc"] ?? ''
                ];
            }
        }

        $faqs = [];
        for ($i = 1; $i <= 4; $i++) {
            if (!empty($extra["faq{$i}_q"])) {
                $faqs[] = [
                    'q' => $extra["faq{$i}_q"],
                    'a' => $extra["faq{$i}_a"] ?? ''
                ];
            }
        }

        return [
            'shortTitle' => $shortTitle,
            'badge' => $cfg['badge'] ?? 'Sydney Specialists',
            'h1' => $cfg['title'] ?? ($shortTitle . ' Sydney'),
            'heroImage' => $extra['heroImage'] ?? $defaultHeroImg,
            'phone' => $extra['phone'] ?? '+61 449 987 411',
            'productsHeading' => $extra['productsHeading'] ?? $defaultProductsHeading,
            'introHtml' => $cfg['description'] ?? '',
            'guideHeading' => $extra['guideHeading'] ?? 'Engineered for Compliance, Visibility & Longevity',
            'guideHtml' => $extra['guideHtml'] ?? '',
            'pillars' => $pillars,
            'faqs' => $faqs
        ];
    }

    // High-Ranking SEO Hub: Vehicle Wraps Sydney
    public function vehicleWraps(): void
    {
        $cfg = \App\Models\Page::getVehicleWrapsConfig();
        $hub = $this->buildHubData($cfg, 'Vehicle Wraps', 'public/assets/images/hero_van_wrap.png', 'Our Commercial Vehicle Wrapping Solutions');

        $catId = 'vehicle-wrapping';
        $products = Product::getAll(['category_id' => $catId, 'active' => 1]);
        $allActive = Product::getAll(['active' => 1]);
        $otherProducts = array_values(array_filter($allActive, function($p) use ($catId) {
            return ($p['category_id'] ?? '') !== $catId;
        }));

        $this->render('service-hub', [
            'hub' => $hub,
            'products' => $products,
            'otherProducts' => $otherProducts,
            'seo_title' => $cfg['seo_title'] ?? 'Vehicle Wraps Sydney | Custom Car, Van & Ute Wraps | PrintSignWrap',
            'seo_desc' => $cfg['seo_desc'] ?? 'Sydney\'s certified vehicle wrap specialists. Full & partial wraps for vans, utes, cars & trucks using 3M & Avery Dennison cast vinyl. Fixed quote & fast turnaround.',
            'seo_keywords' => $cfg['seo_keywords'] ?? 'vehicle wraps sydney, car wrap sydney, ute wrapping sydney, van wrap sydney, truck signage sydney, fleet wrapping sydney, vehicle wrap cost sydney'
        ]);
    }

    // High-Ranking SEO Hub: Business Signage Sydney
    public function signage(): void
    {
        $cfg = \App\Models\Page::getSignageConfig();
        $hub = $this->buildHubData($cfg, 'Signage', 'public/uploads/custom-3d-letter-signage-1787308574.jpg', 'Our Commercial Signage Solutions');

        $catId = 'signage';
        $products = Product::getAll(['category_id' => $catId, 'active' => 1]);
        $allActive = Product::getAll(['active' => 1]);
        $otherProducts = array_values(array_filter($allActive, function($p) use ($catId) {
            return ($p['category_id'] ?? '') !== $catId;
        }));

        $this->render('service-hub', [
            'hub' => $hub,
            'products' => $products,
            'otherProducts' => $otherProducts,
            'seo_title' => $cfg['seo_title'] ?? 'Business Signage Sydney | Shopfront, 3D Letters & Light Boxes | PrintSignWrap',
            'seo_desc' => $cfg['seo_desc'] ?? 'Elevate your commercial presence with Sydney\'s leading sign makers. 3D illuminated letters, shopfront signage, LED neon, acrylic reception signs & lightboxes.',
            'seo_keywords' => $cfg['seo_keywords'] ?? 'business signage sydney, shopfront signage sydney, 3d letter signage sydney, light box signage sydney, acrylic signage sydney, corflute signage sydney, pylon signage sydney'
        ]);
    }

    // High-Ranking SEO Hub: Digital Printing Sydney
    public function digitalPrinting(): void
    {
        $cfg = \App\Models\Page::getDigitalPrintingConfig();
        $hub = $this->buildHubData($cfg, 'Digital Printing', 'public/assets/images/fav_brochures.png', 'Our Digital & Offset Printing Solutions');

        $catId = 'digitl-printing';
        $products = Product::getAll(['category_id' => $catId, 'active' => 1]);
        $allActive = Product::getAll(['active' => 1]);
        $otherProducts = array_values(array_filter($allActive, function($p) use ($catId) {
            return ($p['category_id'] ?? '') !== $catId;
        }));

        $this->render('service-hub', [
            'hub' => $hub,
            'products' => $products,
            'otherProducts' => $otherProducts,
            'seo_title' => $cfg['seo_title'] ?? 'Commercial Digital Printing Sydney | Fast Quality Print | PrintSignWrap',
            'seo_desc' => $cfg['seo_desc'] ?? 'High-definition digital printing in Sydney. Custom booklets, brochures, presentation folders, invoice books, menus & printed bags with fast local delivery.',
            'seo_keywords' => $cfg['seo_keywords'] ?? 'digital printing sydney, booklet printing sydney, brochure printing sydney, menu printing sydney, presentation folders sydney, custom invoice books sydney, custom printed bags sydney'
        ]);
    }

    // High-Ranking SEO Hub: Print & Display Sydney
    public function printDisplay(): void
    {
        $cfg = \App\Models\Page::getPrintDisplayConfig();
        $hub = $this->buildHubData($cfg, 'Print & Display', 'public/assets/images/fav_pull_up_banners.png', 'Our Large-Format Banners & Event Displays');

        $catId = 'print-display';
        $products = Product::getAll(['category_id' => $catId, 'active' => 1]);
        $allActive = Product::getAll(['active' => 1]);
        $otherProducts = array_values(array_filter($allActive, function($p) use ($catId) {
            return ($p['category_id'] ?? '') !== $catId;
        }));

        $this->render('service-hub', [
            'hub' => $hub,
            'products' => $products,
            'otherProducts' => $otherProducts,
            'seo_title' => $cfg['seo_title'] ?? 'Print & Display Sydney | Pull Up Banners, Flags & Trade Shows | PrintSignWrap',
            'seo_desc' => $cfg['seo_desc'] ?? 'High-impact exhibition, event, and banner printing in Sydney. Pull-up banners, outdoor fence mesh, vinyl banners & trade show displays with fast turnaround.',
            'seo_keywords' => $cfg['seo_keywords'] ?? 'banner printing sydney, pull up banner sydney, mesh banner printing sydney, vinyl banner sydney, exhibition stands sydney, trade show display sydney, teardrop flags sydney'
        ]);
    }
}
