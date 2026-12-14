<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Media
{
    public static function getAll(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM media ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function get(string $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM media WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $m = $stmt->fetch();
        return $m ?: null;
    }

    public static function save(array $m): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO media (id, filename, filepath, file_size, file_type)
            VALUES (:id, :filename, :filepath, :file_size, :file_type)
            ON DUPLICATE KEY UPDATE
                filename = VALUES(filename),
                filepath = VALUES(filepath),
                file_size = VALUES(file_size),
                file_type = VALUES(file_type)
        ");

        return $stmt->execute([
            'id' => $m['id'],
            'filename' => $m['filename'],
            'filepath' => $m['filepath'],
            'file_size' => (int)($m['file_size'] ?? 0),
            'file_type' => $m['file_type'] ?? null
        ]);
    }

    // Delete database media record and remove corresponding physical file
    public static function delete(string $id): bool
    {
        $media = self::get($id);
        if (!$media) return false;

        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM media WHERE id = :id");
        $success = $stmt->execute(['id' => $id]);

        if ($success) {
            // Delete physical file
            $publicDir = dirname(dirname(__DIR__)) . '/public/';
            $filePath = $publicDir . ltrim($media['filepath'], '/');
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        return $success;
    }
}
