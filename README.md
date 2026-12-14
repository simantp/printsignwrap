# PrintSignWrap Sydney — Website & Custom CMS

Production web application and custom Content Management System (CMS) for **PrintSignWrap** ([printsignwrap.com.au](https://printsignwrap.com.au)), a Sydney-based commercial signage, vehicle wrapping, and digital printing studio located at **74A Belmore Road North, Riverwood NSW 2210**.

---

## Tech Stack & Framework

This project uses a **custom, zero-dependency PHP MVC architecture** (no Laravel/Symfony/Composer or Node/npm runtime dependencies):

- **Language & Runtime:** PHP 7.4+ / 8.x (tested on PHP 8.2) with extensions `pdo`, `pdo_mysql`, and `gd`
- **Architecture:** Custom PSR-4-style autoloader (`App\` namespace mapped to `src/`) and MVC pattern (`Core`, `Controllers`, `Models`, `Views`)
- **Database:** MySQL 5.7+ / MariaDB 10.3+ (`utf8mb4`), accessed via PHP PDO with native prepared statements (`PDO::ATTR_EMULATE_PREPARES => false`)
- **Frontend:** Server-rendered PHP views with vanilla CSS and vanilla JavaScript (`public/assets/css/`, `public/assets/js/`)
- **Asset Pipeline:** Custom PHP/PowerShell CSS & JS minifier (`bin/build.php`, `bin/build.ps1`)
- **Web Server:** Apache with `mod_rewrite`, `mod_expires`, and `mod_headers` (`public/.htaccess`), or PHP's built-in development server for local work

---

## Directory Structure

```text
├── bin/
│   ├── build.php                # CSS/JS minifier (produces *.min.css / *.min.js)
│   ├── build.ps1                # Windows PowerShell wrapper for build.php
│   └── generate_sitemap.php     # CLI sitemap generator
├── database/
│   ├── migrations/              # Incremental SQL/PHP migrations
│   ├── migrate.php              # CLI database & seed runner
│   ├── schema.sql               # Full MySQL table definitions
│   ├── seeds.sql                # Initial categories, pages, products, and admin user
│   └── update_brand.php         # Brand/SEO content update helper
├── public/                      # Web document root
│   ├── assets/
│   │   ├── css/                 # style.css, admin.css + minified builds
│   │   ├── images/              # Static site images & branding
│   │   └── js/                  # app.js, admin_products.js + minified builds
│   ├── uploads/                 # Uploaded product, hero, and promo media
│   ├── .htaccess                # HTTPS/non-www 301s, front-controller rewrite, caching, security headers
│   ├── index.php                # Application entry point, autoloader, .env loader, route definitions
│   ├── robots.txt               # Search engine crawler directives
│   └── sitemap.xml              # Generated XML sitemap
├── src/
│   ├── Controllers/
│   │   ├── AdminController.php  # Auth, dashboard, products, categories, media, pages, inquiries, sitemap
│   │   ├── ContactController.php# Contact page & quote/brief submission
│   │   ├── HomeController.php   # Homepage & About page
│   │   └── ProductController.php# Catalog, product details, and Sydney SEO service hubs
│   ├── Core/
│   │   ├── Controller.php       # Base controller (render, json, redirect)
│   │   ├── Database.php         # Singleton PDO connection manager
│   │   ├── DotEnv.php           # Lightweight .env file parser
│   │   ├── Router.php           # Regex route matcher ({slug} wildcards, GET/POST/HEAD)
│   │   ├── Session.php          # Session lifecycle, auth guards, and CSRF token validation
│   │   └── View.php             # Template renderer with $escape, $route, and global page config injection
│   ├── Models/
│   │   ├── Category.php
│   │   ├── Media.php
│   │   ├── Message.php
│   │   ├── Page.php
│   │   ├── Product.php
│   │   └── User.php
│   └── Views/
│       ├── admin/               # Dashboard, Products, Categories, Media, Pages, Settings, Inquiries, Login
│       ├── layout/              # header.php, footer.php, admin_header.php, admin_footer.php
│       ├── 404.php
│       ├── about.php
│       ├── catalog.php
│       ├── contact.php
│       ├── details.php
│       ├── home.php
│       └── service-hub.php
├── .env.example                 # Environment configuration template
├── INSTALL.md                   # Local installation guide
└── run_local.ps1                # XAMPP local launcher script
```

---

## Core Features

### Public Website & SEO Architecture
- **High-Intent Sydney Service Hubs:** Dedicated landing pages with hero media, value pillars, category-filtered product grids, cross-selling sections, Sydney suburb coverage, and FAQ accordions:
  - `/vehicle-wraps-sydney`
  - `/signage-sydney`
  - `/digital-printing-sydney`
  - `/print-display-sydney`
- **Product Catalog & Detail Pages:** Filterable catalog (`/products`) and SEO-friendly product pages (`/product/{slug}`) with image galleries, specifications, related products, and direct call/quote CTAs.
- **Structured Data (JSON-LD):** Dynamic `Organization`, `LocalBusiness` / `ProfessionalService` (with Riverwood NSW 2210 NAP & geo coordinates), `Product`, `BreadcrumbList`, and `FAQPage` schemas rendered in `src/Views/layout/header.php` and views.
- **Technical SEO & Security:** Canonical non-www HTTPS enforcement, browser caching (`mod_expires`), `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, OpenGraph/Twitter meta tags, and XML sitemap generation (`/sitemap.xml`).
- **Contact & Quote Briefs:** AJAX-enabled project brief form (`/contact/submit`) with CSRF verification.

### Admin CMS (`/admin`)
- **Authentication & Security:** Session-based login with password hashing and CSRF token validation across all POST actions.
- **9-Tab Page Content & SEO Editor (`/admin/pages`):** Manage copy, hero images, stats, FAQs, operating hours, promo banners, and SEO meta tags for Home, Vehicle Wraps, Signage, Digital Printing, Print & Display, About, Contact, Catalog FAQ, and Global SEO.
- **Product & Category Management (`/admin/products`, `/admin/categories`):** Full CRUD for products, multi-image galleries, specs, key-value parameters, flags (`featured`, `new`, `bestseller`), and category ordering.
- **Media Library (`/admin/media`):** Image upload with automatic GD resizing and compression (`AdminController.php`).
- **Inquiries Inbox (`/admin/inquiries`):** View and manage submitted customer quote requests.

---

## Application Routes

Defined in `public/index.php`:

| Method | Path | Handler | Purpose |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `HomeController@index` | Homepage |
| `GET` | `/about` | `HomeController@about` | About Studio page |
| `GET` | `/contact` | `ContactController@index` | Contact & quote page |
| `POST` | `/contact/submit` | `ContactController@submit` | Submit project brief |
| `GET` | `/products` | `ProductController@index` | Filterable product catalog |
| `GET` | `/product/{slug}` | `ProductController@details` | Individual product page |
| `GET` | `/vehicle-wraps-sydney` | `ProductController@vehicleWraps` | Vehicle Wraps service hub |
| `GET` | `/signage-sydney` | `ProductController@signage` | Signage service hub |
| `GET` | `/digital-printing-sydney` | `ProductController@digitalPrinting` | Digital Printing service hub |
| `GET` | `/print-display-sydney` | `ProductController@printDisplay` | Print & Display service hub |
| `GET` | `/sitemap.xml` | `AdminController@sitemap` | Dynamic XML sitemap |
| `GET` / `POST` | `/admin` | `AdminController@login` / `auth` | Admin login |
| `GET` | `/admin/logout` | `AdminController@logout` | Admin logout |
| `GET` | `/admin/dashboard` | `AdminController@dashboard` | Admin overview |
| `GET` / `POST` | `/admin/products` | `AdminController@products` | Product CRUD |
| `GET` / `POST` | `/admin/categories` | `AdminController@categories` | Category CRUD |
| `GET` / `POST` | `/admin/media` | `AdminController@media` | Media manager |
| `GET` / `POST` | `/admin/pages` | `AdminController@pages` | CMS Page & SEO editor |
| `GET` / `POST` | `/admin/settings` | `AdminController@settings` | Admin account settings |
| `GET` / `POST` | `/admin/inquiries` | `AdminController@inquiries` | Customer inquiries |
| `POST` | `/admin/products/ai-import` | `AdminController@aiImport` | AI product import helper |

---

## Database Schema

Defined in `database/schema.sql` (InnoDB, `utf8mb4_unicode_ci`):

- **Access Control:** `roles`, `permissions`, `role_permissions`, `users`
- **Catalog:** `categories`, `products`, `product_images`, `product_specs`, `product_details`
- **CMS & Operations:** `pages`, `settings`, `media`, `contact_messages`

---

## Local Development Setup

1. **Configure Environment:**
   ```bash
   cp .env.example .env
   ```
   Update `.env` with your local database credentials (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) and set `APP_ENV=local` and `APP_URL=http://localhost:8080`.

2. **Initialize Database & Seed Data:**
   Ensure MySQL is running, then execute:
   ```bash
   php database/migrate.php
   ```

3. **Build Production Assets (Optional):**
   When `APP_ENV=production`, `src/Core/View.php` loads `*.min.css` and `*.min.js`. Rebuild them after editing CSS/JS:
   ```bash
   php bin/build.php
   ```

4. **Start the Local Server:**
   ```bash
   php -S localhost:8080 -t public
   ```
   Or on Windows with XAMPP:
   ```powershell
   powershell -ExecutionPolicy Bypass -File .\run_local.ps1
   ```

   - **Frontend:** `http://localhost:8080`
   - **Admin CMS:** `http://localhost:8080/admin` (see `INSTALL.md` for default seeded credentials; change them immediately in **Settings**).
