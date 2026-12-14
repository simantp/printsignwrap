<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Message
{
    public static function getAll(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function get(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM contact_messages WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $msg = $stmt->fetch();
        return $msg ?: null;
    }

    // Save client brief message to database
    public static function save(array $msg): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO contact_messages (name, email, phone, subject, message, status)
            VALUES (:name, :email, :phone, :subject, :message, :status)
        ");

        return $stmt->execute([
            'name' => $msg['name'],
            'email' => $msg['email'],
            'phone' => $msg['phone'] ?? null,
            'subject' => $msg['subject'] ?? 'Website Inquiry',
            'message' => $msg['message'],
            'status' => $msg['status'] ?? 'unread'
        ]);
    }

    // Update status
    public static function updateStatus(int $id, string $status): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE contact_messages SET status = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }
}
