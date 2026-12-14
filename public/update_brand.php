<?php
// public/update_brand.php
// Temporary script to migrate database brand content on live hosting server

require_once __DIR__ . '/index.php';

use App\Core\Database;

try {
    $db = Database::getConnection();
    
    // 1. Update Home Page Info
    $homeDesc = "From vehicle wraps and building signage to trade show displays and offset printing, we design, print, and install high-impact signage that gets your brand noticed. Choose Sydney's leading printing and signage team.";
    $homeSeoTitle = "PrintSignWrap - Complete Printing, Signage & Vehicle Wraps Sydney";
    $homeSeoDesc = "Sydney's complete printing, signage and vehicle wrap agency. High-impact wraps, offset printing, shopfront letters, banners, and promotional gifting designed and installed by certified experts.";
    $homeSeoKeywords = "printing, signage, vehicle wraps, sydney wraps, 3d letters, offset printing, banners, riverwood, hscreations";
    $homeExtra = json_encode([
        "heroBtnQuoteText" => "Get a free quote",
        "heroBtnWorkText" => "View our work",
        "statClients" => "2,400+",
        "statYears" => "12",
        "statTurnaround" => "< 24h",
        "showcaseTitle" => "A few favourites from the studio.",
        "showcaseDesc" => "From cars to high-rises, browse our gallery of recent projects to find inspiration for your brand's next step.",
        "whyTitle" => "Studio-grade craft, end-to-end.",
        "whyDesc" => "From the first sketch to the final install, our sign writers bring your brand to life with premium materials and flawless installation."
    ]);
    
    $stmt = $db->prepare("UPDATE pages SET description = ?, extra_content = ?, seo_title = ?, seo_desc = ?, seo_keywords = ? WHERE id = 'home'");
    $stmt->execute([$homeDesc, $homeExtra, $homeSeoTitle, $homeSeoDesc, $homeSeoKeywords]);

    // 2. Update About Page Info
    $aboutDesc = "PrintSignWrap is a complete printing and signage solution company based in Sydney, Australia. As a proud sister company of hscreations (with branches in Sydney and Riverwood), we deliver premium design, offset printing, large-format production, and expert installation services.";
    $aboutExtra = json_encode([
        "heroP1" => "PrintSignWrap is a complete printing and signage solution company based in Sydney, Australia. As a proud sister company of hscreations (with branches in Sydney and Riverwood), we deliver premium design, offset printing, large-format production, and expert installation services.",
        "heroP2" => "We treat every job like a brand launch, bringing years of craft-led experience to every project. Every job starts with a quick inquiry, a real conversation, and a fixed quote.",
        "heroBtnText" => "Start a project"
    ]);
    $aboutSeoTitle = "About Us - PrintSignWrap Sydney";
    $aboutSeoDesc = "Learn about PrintSignWrap, Sydney's leading complete printing, signage, and vehicle wrap studio. Proud sister company of hscreations (Sydney & Riverwood).";
    $aboutSeoKeywords = "about printsignwrap, sign writers, printing sydney, riverwood printing, hscreations sister company";
    
    $stmt = $db->prepare("UPDATE pages SET description = ?, extra_content = ?, seo_title = ?, seo_desc = ?, seo_keywords = ? WHERE id = 'about'");
    $stmt->execute([$aboutDesc, $aboutExtra, $aboutSeoTitle, $aboutSeoDesc, $aboutSeoKeywords]);

    // 3. Update Contact Page Info
    $contactExtra = json_encode([
        "phone" => "1300 792 272",
        "email" => "info@printsignwrap.com.au",
        "studioAddress" => "Sydney & Riverwood, NSW, Australia",
        "hoursTitle" => "Studio Hours",
        "hoursTime" => "Mon – Fri · 8:30am – 5:30pm",
        "hoursNote" => "Saturdays by appointment."
    ]);
    $contactSeoTitle = "Contact Us - PrintSignWrap Sydney";
    $contactSeoDesc = "Get a free quote for your signage, vehicle wrap, custom printing, or branded merchandise project in Sydney and Riverwood. Send us your brief today.";
    $contactSeoKeywords = "contact printsignwrap, free quote, enquire, sydney printing, riverwood printing";
    
    $stmt = $db->prepare("UPDATE pages SET extra_content = ?, seo_title = ?, seo_desc = ?, seo_keywords = ? WHERE id = 'contact'");
    $stmt->execute([$contactExtra, $contactSeoTitle, $contactSeoDesc, $contactSeoKeywords]);

    // 4. Update Global Page Info
    $globalTitle = "PrintSignWrap - Complete Printing Solutions Sydney";
    $globalDesc = "Sydney's professional printing, signage, and vehicle wrap agency. Delivering premium design, manufacturing, and installation.";
    $globalExtra = json_encode([
        "seoProductsTitle" => "Products Catalog - PrintSignWrap Sydney",
        "seoProductsDesc" => "Explore our catalog of premium signage, custom offset print, banners, vehicle wraps, and branded corporate gifts in Sydney and Riverwood.",
        "seoProductsKeywords" => "catalog, signage range, banners, gift hampers, uniforms, sydney, hscreations"
    ]);
    
    $stmt = $db->prepare("UPDATE pages SET title = ?, description = ?, extra_content = ? WHERE id = 'global'");
    $stmt->execute([$globalTitle, $globalDesc, $globalExtra]);

    echo "<h1>Database updated successfully!</h1><p>The PrintSignWrap brand copy, locations, and SEO fields have been updated.</p><p style='color:red;'><strong>Important: Please delete update_brand.php from your public_html folder now for security.</strong></p>";
} catch (\Exception $e) {
    echo "<h1>Error updating database</h1><p>" . $e->getMessage() . "</p>";
}
