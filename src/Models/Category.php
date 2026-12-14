<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Category
{
    public static function getAll(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM categories ORDER BY display_order ASC");
        return $stmt->fetchAll();
    }

    public static function get(string $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM categories WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $cat = $stmt->fetch();
        return $cat ?: null;
    }

    public static function save(array $cat): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO categories (id, name, parent_id, description, display_order, active)
            VALUES (:id, :name, :parent_id, :description, :display_order, :active)
            ON DUPLICATE KEY UPDATE
                name = VALUES(name),
                parent_id = VALUES(parent_id),
                description = VALUES(description),
                display_order = VALUES(display_order),
                active = VALUES(active)
        ");

        return $stmt->execute([
            'id' => $cat['id'],
            'name' => $cat['name'],
            'parent_id' => !empty($cat['parent_id']) ? $cat['parent_id'] : null,
            'description' => $cat['description'] ?? null,
            'display_order' => (int)($cat['display_order'] ?? 0),
            'active' => (int)($cat['active'] ?? 1)
        ]);
    }

    public static function delete(string $id): bool
    {
        $db = Database::getConnection();
        
        // Detach child categories (set parent_id to null)
        $stmtChildren = $db->prepare("UPDATE categories SET parent_id = NULL WHERE parent_id = :id");
        $stmtChildren->execute(['id' => $id]);

        $stmt = $db->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
