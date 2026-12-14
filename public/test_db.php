<?php
// Temporary Database Diagnostics Script for Omnimark

// Register custom PSR-4 autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = dirname(__DIR__) . '/src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load Environment configurations
$envFile = '';
$pathsToCheck = [
    dirname(__DIR__) . '/.env',       // Standard parent folder
    __DIR__ . '/.env',                // Same folder as test_db.php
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
    die("Error: .env file is missing in the project root. Checked paths: " . implode(', ', $pathsToCheck));
}

try {
    $db = \App\Core\Database::getConnection();
    echo "<h1>Database Connection: SUCCESS</h1>";
    echo "<p><strong>Configured Database Name:</strong> " . htmlspecialchars($_ENV['DB_DATABASE'] ?? '') . "</p>";
    echo "<p><strong>Configured Host:</strong> " . htmlspecialchars($_ENV['DB_HOST'] ?? '') . "</p>";
    
    // Check tables
    $tablesStmt = $db->query("SHOW TABLES");
    $tables = $tablesStmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<h2>Tables in Database:</h2>";
    echo "<ul>";
    foreach ($tables as $t) {
        echo "<li>" . htmlspecialchars($t) . "</li>";
    }
    echo "</ul>";
    
    if (in_array('users', $tables)) {
        // Query registered users (names and emails only, omitting hashes for security)
        $usersStmt = $db->query("SELECT id, username, email, role_id FROM users");
        $users = $usersStmt->fetchAll();
        
        echo "<h2>Registered Users count: " . count($users) . "</h2>";
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role ID</th></tr>";
        foreach ($users as $u) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($u['id']) . "</td>";
            echo "<td>" . htmlspecialchars($u['username']) . "</td>";
            echo "<td>" . htmlspecialchars($u['email']) . "</td>";
            echo "<td>" . htmlspecialchars($u['role_id']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red;'><strong>Warning:</strong> The 'users' table does not exist in this database. Please run the schema.sql migration.</p>";
    }
    
} catch (\Exception $e) {
    echo "<h1 style='color:red;'>Database Connection: FAILED</h1>";
    echo "<p><strong>Error Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<p style='margin-top:40px; font-style:italic;'>Please delete this file (<code>public/test_db.php</code>) from your hosting after reviewing to maintain security.</p>";
