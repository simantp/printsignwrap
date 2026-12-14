<?php
// Simple CLI Database Migration Runner

$envFile = dirname(__DIR__) . '/.env';
if (!file_exists($envFile)) {
    $envFile = __DIR__ . '/../.env';
    if (!file_exists($envFile)) {
        die("Error: .env file not found. Copy .env.example to .env and configure database credentials.\n");
    }
}

// Load env variables
$env = [];
$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    if (strpos(trim($line), '#') === 0) continue;
    $parts = explode('=', $line, 2);
    if (count($parts) === 2) {
        $env[trim($parts[0])] = trim($parts[1]);
    }
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '3306';
$dbname = $env['DB_DATABASE'] ?? 'omnimark_db';
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';

echo "Connecting to MySQL server at {$host}:{$port}...\n";

try {
    // Connect to MySQL server first without selecting DB to create it if it doesn't exist
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "Creating database if it doesn't exist: `{$dbname}`...\n";
    $pdo->exec("USE `{$dbname}`;");
    
    // Check if products table already exists to prevent losing user data
    $tableExists = false;
    try {
        $result = $pdo->query("SELECT 1 FROM `products` LIMIT 1");
        $tableExists = ($result !== false);
    } catch (Exception $e) {
        $tableExists = false;
    }

    if ($tableExists) {
        echo "Database `{$dbname}` is already initialized. Skipping migration to preserve user data.\n";
        exit;
    }
    
    echo "Executing schema.sql...\n";
    $schemaSql = file_get_contents(__DIR__ . '/schema.sql');
    
    // Split queries by semicolon to execute them step by step if needed (safer for PDO)
    // PDO exec handles multiple statements but some servers restrict it. We'll run it directly.
    $pdo->exec($schemaSql);
    echo "Schema tables created successfully!\n";
    
    echo "Executing seeds.sql...\n";
    $seedsSql = file_get_contents(__DIR__ . '/seeds.sql');
    $pdo->exec($seedsSql);
    echo "Seed data inserted successfully!\n";
    
    echo "Migration complete! Omnimark database is ready for production.\n";
} catch (PDOException $e) {
    die("Database Migration Error: " . $e->getMessage() . "\n");
}
