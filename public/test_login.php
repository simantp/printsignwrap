<?php
// Temporary Login Diagnostics Script for Omnimark

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = dirname(__DIR__) . '/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

// Load Env
$envFile = '';
$pathsToCheck = [
    dirname(__DIR__) . '/.env',
    __DIR__ . '/.env',
    dirname(dirname(__DIR__)) . '/.env'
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
    die("Error: .env file is missing.");
}

\App\Core\Session::start();

echo "<h1>Login Debug Diagnostics</h1>";

try {
    $db = \App\Core\Database::getConnection();
    
    // 1. Fetch user 'admin'
    $stmt = $db->prepare("SELECT * FROM users WHERE username = 'admin' LIMIT 1");
    $stmt->execute();
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p style='color:green;'><strong>1. User 'admin' exists in database:</strong> YES</p>";
        echo "<p><strong>Seeded Username:</strong> " . htmlspecialchars($user['username']) . "</p>";
        echo "<p><strong>Hash in Database:</strong> <code>" . htmlspecialchars($user['password_hash']) . "</code> (Length: " . strlen($user['password_hash']) . ")</p>";
        
        // 2. Test password verify
        $verifySuccess = password_verify('admin123', $user['password_hash']);
        if ($verifySuccess) {
            echo "<p style='color:green;'><strong>2. Password verify check for 'admin123':</strong> SUCCESS (Verified! Password matches hash)</p>";
        } else {
            echo "<p style='color:red;'><strong>2. Password verify check for 'admin123':</strong> FAILED (Password does not match hash. Please run the SQL UPDATE query in phpMyAdmin)</p>";
        }
    } else {
        echo "<p style='color:red;'><strong>1. User 'admin' exists in database:</strong> NO (The user 'admin' was not found in your database. Please run the seeds.sql script in phpMyAdmin)</p>";
    }
    
    // 3. Test Session Saving
    $_SESSION['test_key'] = 'omnimark_session_ok';
    echo "<h2>Session Diagnostics</h2>";
    echo "<p><strong>Current Session ID:</strong> " . session_id() . "</p>";
    echo "<p><strong>Session Cookie parameters:</strong> <pre>" . print_r(session_get_cookie_params(), true) . "</pre></p>";
    echo "<p><strong>Session state:</strong> " . (isset($_SESSION['test_key']) ? "OK (Writing to session works)" : "FAILED (Could not write to session)") . "</p>";
    
} catch (\Exception $e) {
    echo "<p style='color:red;'><strong>Database Connection Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<p style='margin-top:40px; font-style:italic;'>Please delete this file (<code>public/test_login.php</code>) from your hosting after reviewing to maintain security.</p>";
