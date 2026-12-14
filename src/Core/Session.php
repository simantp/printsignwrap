<?php
namespace App\Core;

class Session
{
    // Start session securely
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Configure secure cookies parameters
            $cookieParams = [
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => isset($_SERVER['HTTPS']), // True if using HTTPS
                'httponly' => true,                  // Protect against XSS session theft
                'samesite' => 'Lax'                  // Protect against CSRF
            ];

            session_set_cookie_params($cookieParams);
            session_cache_limiter('none');
            session_start();
        }

        // Generate CSRF token if missing
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    // CSRF Token Getter
    public static function getCsrfToken(): string
    {
        self::start();
        return $_SESSION['csrf_token'] ?? '';
    }

    // Validate CSRF Token
    public static function validateCsrfToken(?string $token): bool
    {
        self::start();
        if (!$token || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    // Authenticate a user
    public static function login(int $userId, string $username, int $roleId): void
    {
        self::start();
        // Regenerate session ID to prevent session fixation attacks
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['role_id'] = $roleId;
        $_SESSION['logged_in'] = true;
        $_SESSION['last_activity'] = time();
    }

    // Clear auth session
    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
    }

    // Check if session authenticated
    public static function isLoggedIn(): bool
    {
        self::start();
        
        // Session timeout check (2 hours)
        $timeout = 7200; 
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            if (time() - ($_SESSION['last_activity'] ?? 0) > $timeout) {
                self::logout();
                return false;
            }
            $_SESSION['last_activity'] = time(); // Update activity time
            return true;
        }
        return false;
    }

    // Middleware: Redirect to login if unauthenticated
    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            $baseUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost:8080', '/');
            header('Location: ' . $baseUrl . '/admin');
            exit;
        }
    }
}
