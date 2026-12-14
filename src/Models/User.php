<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    // Authenticate user via username and password check
    public static function authenticate(string $username, string $password): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }

        return null;
    }

    // Update user password securely
    public static function updatePassword(int $userId, string $newPassword): bool
    {
        $db = Database::getConnection();
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 10]);
        $stmt = $db->prepare("UPDATE users SET password_hash = :hash WHERE id = :id");
        return $stmt->execute(['hash' => $hash, 'id' => $userId]);
    }

    // Retrieve user details
    public static function getUser(int $userId): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT id, username, email, role_id FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
}
