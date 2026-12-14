<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;
use App\Models\Product;

class HomeController extends Controller
{
    // Render Home Page
    public function index(): void
    {
        $homeContent = Page::getPage('home');
        
        // Fetch featured or active products for favourites showcase
        $allProducts = Product::getAll(['active' => 1]);
        $featuredProducts = array_filter($allProducts, function($p) {
            return (bool)($p['featured'] ?? false);
        });

        // Fallback: If no products marked featured, show first 6 active products
        if (empty($featuredProducts)) {
            $featuredProducts = array_slice($allProducts, 0, 6);
        } else {
            $featuredProducts = array_slice($featuredProducts, 0, 6);
        }

        $this->render('home', [
            'page' => $homeContent,
            'featuredProducts' => $featuredProducts
        ]);
    }

    // Render About Page
    public function about(): void
    {
        $aboutContent = Page::getPage('about');
        $this->render('about', [
            'page' => $aboutContent
        ]);
    }
}
