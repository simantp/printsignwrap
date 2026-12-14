<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Dynamic SEO Metadata Hydration -->
  <?php
  $appUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost:8080', '/');
  $currentUri = strtok($_SERVER['REQUEST_URI'], '?');
  $canonicalUrl = $appUrl . $currentUri;

  if (isset($product)) {
      $hasSydney = stripos($product['name'], 'sydney') !== false;
      $productPrefix = $hasSydney ? $product['name'] : $product['name'] . " Sydney";
      $resolved_title = $escape($productPrefix) . " | PrintSignWrap";
      
      $raw_desc = strip_tags($product['summary'] ?: ($product['description'] ?? ''));
      if (empty($raw_desc)) {
          $resolved_desc = $escape($product['name'] . " in Sydney by PrintSignWrap. Premium materials, fast turnaround & certified installation. Request a free quote today!");
      } else {
          $customDesc = $product['name'] . " Sydney: " . $raw_desc . " Request a free quote today!";
          if (function_exists('mb_strimwidth')) {
              $resolved_desc = $escape(mb_strimwidth($customDesc, 0, 160, "..."));
          } else {
              $resolved_desc = $escape(strlen($customDesc) > 160 ? substr($customDesc, 0, 157) . '...' : $customDesc);
          }
      }
      $rawProductImg = $product['image'] ?? 'assets/images/logo.png';
      if (strpos($rawProductImg, 'public/') === 0) {
          $rawProductImg = substr($rawProductImg, 7);
      }
      $resolved_image = $appUrl . '/' . ltrim($rawProductImg, '/');
      $resolved_keywords = $escape($product['name'] . " sydney, custom " . strtolower($product['name']) . ", commercial signage sydney, vehicle wraps sydney, printsignwrap");
  } else {
      $resolved_title = $escape($seo_title ?? ($page['seo_title'] ?? ($global['title'] ?? 'Signage & Vehicle Wraps Sydney | PrintSignWrap')));
      $resolved_desc = $escape($seo_desc ?? ($page['seo_desc'] ?? ($global['extra']['seoHomeDesc'] ?? 'Sydney\'s leading complete printing, commercial signage & vehicle wrap experts. Custom shopfront signs, 3D letters, car & van wraps. Free quotes!')));
      $resolved_image = $appUrl . '/assets/images/logo.png';
      $resolved_keywords = $escape($seo_keywords ?? ($page['seo_keywords'] ?? ($global['extra']['seoHomeKeywords'] ?? 'signage sydney, vehicle wraps sydney, car wrap sydney, 3d letters sydney, digital printing sydney')));
  }
  ?>
  <title><?php echo $resolved_title; ?></title>
  <meta name="description" content="<?php echo $resolved_desc; ?>">
  <meta name="keywords" content="<?php echo $resolved_keywords; ?>">
  <link rel="canonical" href="<?php echo $canonicalUrl; ?>">
  <?php 
  $gscToken = $_ENV['GOOGLE_SITE_VERIFICATION'] ?? ($global['extra']['gscVerification'] ?? '');
  if (!empty($gscToken)): ?>
  <meta name="google-site-verification" content="<?php echo $escape($gscToken); ?>">
  <?php endif; ?>

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo $canonicalUrl; ?>">
  <meta property="og:title" content="<?php echo $resolved_title; ?>">
  <meta property="og:description" content="<?php echo $resolved_desc; ?>">
  <meta property="og:image" content="<?php echo $resolved_image; ?>">

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image">
  <meta property="twitter:url" content="<?php echo $canonicalUrl; ?>">
  <meta property="twitter:title" content="<?php echo $resolved_title; ?>">
  <meta property="twitter:description" content="<?php echo $resolved_desc; ?>">
  <meta property="twitter:image" content="<?php echo $resolved_image; ?>">

  <!-- Structured Data JSON-LD -->
  <script type="application/ld+json">
  <?php
  $organizationSchema = [
      "@context" => "https://schema.org",
      "@type" => "Organization",
      "name" => "PrintSignWrap",
      "alternateName" => "Print Sign Wrap Sydney",
      "url" => $appUrl,
      "logo" => $appUrl . "/assets/images/logo.png",
      "contactPoint" => [
          "@type" => "ContactPoint",
          "telephone" => "+61 449 987 411",
          "contactType" => "customer service",
          "areaServed" => "AU",
          "availableLanguage" => "en"
      ],
      "address" => [
          "@type" => "PostalAddress",
          "streetAddress" => "74A Belmore Road North",
          "addressLocality" => "Riverwood",
          "addressRegion" => "NSW",
          "postalCode" => "2210",
          "addressCountry" => "AU"
      ]
  ];

  $localBusinessSchema = [
      "@context" => "https://schema.org",
      "@type" => ["LocalBusiness", "ProfessionalService"],
      "name" => "Print Sign Wrap",
      "alternateName" => "PrintSignWrap Sydney",
      "description" => "Sydney's premier complete commercial printing, signage & vehicle wrap studio located at 74A Belmore Road North, Riverwood NSW 2210.",
      "image" => $appUrl . "/assets/images/logo.png",
      "@id" => $appUrl . "/#localbusiness",
      "url" => $appUrl,
      "telephone" => "+61 449 987 411",
      "email" => "info@printsignwrap.com.au",
      "priceRange" => "$$",
      "address" => [
          "@type" => "PostalAddress",
          "streetAddress" => "74A Belmore Road North",
          "addressLocality" => "Riverwood, Sydney",
          "addressRegion" => "NSW",
          "postalCode" => "2210",
          "addressCountry" => "AU"
      ],
      "geo" => [
          "@type" => "GeoCoordinates",
          "latitude" => -33.9550,
          "longitude" => 151.0514
      ],
      "openingHoursSpecification" => [
          [
              "@type" => "OpeningHoursSpecification",
              "dayOfWeek" => ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
              "opens" => "08:30",
              "closes" => "17:30"
          ]
      ],
      "areaServed" => [
          "Sydney CBD", "Parramatta", "Alexandria", "Riverwood", "Bankstown", 
          "Silverwater", "North Sydney", "Blacktown", "Penrith", "Liverpool", 
          "Campbelltown", "Castle Hill", "Mascot", "Sutherland Shire"
      ]
  ];

  $schemas = [$organizationSchema, $localBusinessSchema];

  if (isset($product)) {
      $productSchema = [
          "@context" => "https://schema.org",
          "@type" => "Product",
          "name" => $product['name'] . " Sydney",
          "image" => $resolved_image,
          "description" => $resolved_desc,
          "sku" => $product['id'],
          "brand" => [
              "@type" => "Brand",
              "name" => "PrintSignWrap"
          ],
          "offers" => [
              "@type" => "Offer",
              "url" => $canonicalUrl,
              "priceCurrency" => "AUD",
              "price" => !empty($product['price']) ? str_replace(['$', ','], '', $product['price']) : "99.00",
              "availability" => "https://schema.org/InStock",
              "seller" => [
                  "@type" => "Organization",
                  "name" => "Print Sign Wrap"
              ]
          ]
      ];
      $schemas[] = $productSchema;

      $breadcrumbSchema = [
          "@context" => "https://schema.org",
          "@type" => "BreadcrumbList",
          "itemListElement" => [
              [
                  "@type" => "ListItem",
                  "position" => 1,
                  "name" => "Home",
                  "item" => $appUrl
              ],
              [
                  "@type" => "ListItem",
                  "position" => 2,
                  "name" => "Products",
                  "item" => $appUrl . "/products"
              ],
              [
                  "@type" => "ListItem",
                  "position" => 3,
                  "name" => $product['name'],
                  "item" => $canonicalUrl
              ]
          ]
      ];
      $schemas[] = $breadcrumbSchema;
  }

  echo json_encode(count($schemas) === 1 ? $schemas[0] : $schemas, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
  ?>
  </script>

  <!-- Stylesheets -->
  <link rel="stylesheet" href="<?php echo $route($cssFile); ?>">
</head>
<body id="home">

  <!-- Top Announcement Banner -->
  <div class="top-banner" id="banner">
    <span>📢 SYDNEY'S LEADING COMPLETE PRINTING, SIGNAGE &amp; VEHICLE WRAP EXPERTS</span>
    <a href="<?php echo $route('contact'); ?>">GET A FREE QUOTE &gt;</a>
  </div>

  <!-- Header Navigation Section -->
  <header class="header">
    <div class="container header-container">
      <!-- Brand Logo -->
      <a href="<?php echo $route(''); ?>" class="logo" style="display: flex; align-items: center;">
        <img src="<?php echo $route('public/assets/images/logo.png'); ?>" alt="PrintSignWrap Logo" style="max-height: 48px; width: auto; object-fit: contain;">
      </a>

      <!-- Navigation Menu links -->
      <nav>
        <ul class="nav-menu" id="nav-menu">
          <li><a href="<?php echo $route(''); ?>" class="nav-link">Home</a></li>
          <li><a href="<?php echo $route('vehicle-wraps-sydney'); ?>" class="nav-link">Vehicle Wraps</a></li>
          <li><a href="<?php echo $route('signage-sydney'); ?>" class="nav-link">Signage</a></li>
          <li><a href="<?php echo $route('digital-printing-sydney'); ?>" class="nav-link">Digital Print</a></li>
          <li><a href="<?php echo $route('products'); ?>" class="nav-link">All Products</a></li>
          <li><a href="<?php echo $route('about'); ?>" class="nav-link">About</a></li>
          <li><a href="<?php echo $route('contact'); ?>" class="nav-link">Contact</a></li>
        </ul>
      </nav>

      <!-- CTA Button -->
      <a href="<?php echo $route('contact'); ?>" class="btn btn-primary nav-cta">Get a quote</a>

      <!-- Mobile Navigation Hamburger Menu Toggle -->
      <button class="hamburger" id="hamburger" aria-label="Toggle menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </header>
