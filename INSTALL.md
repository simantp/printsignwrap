# Local Installation Guide - Omnimark Web Application

This guide contains the requirements and step-by-step instructions to set up and run the Omnimark website and CMS backend locally.

---

## 1. Prerequisites
Before setting up the project, ensure you have the following software installed:
* **PHP**: Version 7.4 or higher (Recommended: PHP 8.x)
* **PHP Extensions**: `pdo`, `pdo_mysql`, `gd` (required for admin image resizing and compression)
* **Database**: MySQL or MariaDB (Version 5.7+ or MariaDB 10.3+)
* **Web Server**: Apache with `mod_rewrite` enabled (optional for local testing; PHP's built-in server can be used)

---

## 2. Directory Structure
Ensure your local folder matches the structure below:
```text
/bin/             # Compilation build scripts
/config/          # Core environment and database configurations
/database/        # MySQL schema, seeds, and migration runner
/public/          # Web document root (index.php, .htaccess, css, js, uploads)
/src/             # Application source code (Controllers, Models, Views, Core)
.env.example      # Environment variables configuration template
```

---

## 3. Step-by-Step Setup

### Step 3.1: Environment Settings
1. In the root directory, copy `.env.example` and rename it to `.env`:
   ```bash
   cp .env.example .env
   ```
2. Open `.env` and fill out your local MySQL credentials:
   ```ini
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=omnimark_db
   DB_USERNAME=root
   DB_PASSWORD=your_mysql_password
   ```

### Step 3.2: Database Migrations
We have written a self-contained CLI database migration runner. Run the command below to automatically create the database, run the schemas, and seed default categories, pages, products, and the administrator account:
```bash
php database/migrate.php
```
*Note: Make sure your MySQL service is running before executing the migrations.*

### Step 3.3: Production Asset Minification
If you want to compile and build the minified production assets locally, execute the compiler:
```bash
# Using PHP
php bin/build.php

# Or on Windows using PowerShell
powershell -ExecutionPolicy Bypass -File .\bin\build.ps1
```

---

## 4. Run the Server
Use PHP's built-in development server to host the website locally. Start the server by pointing the document root directly to the `/public` folder:
```bash
php -S localhost:8080 -t public
```

Now, open your web browser and navigate to:
* **Frontend Site**: `http://localhost:8080`
* **Admin CMS Panel**: `http://localhost:8080/admin`

---

## 5. Default Admin Credentials
To log in and manage page content, products, or upload media files, use the default seeded credentials:
* **Username**: `admin`
* **Password**: `admin123`

> [!WARNING]
> For security, please log in to the admin panel, navigate to **Settings**, and change the default administrator password immediately.
