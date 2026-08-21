<?php
require_once __DIR__ . '/../Database.php';

final class Notification
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('INSERT INTO notifications (recipient_user_id, type, message, related_type, related_id) VALUES (:recipient_user_id, :type, :message, :related_type, :related_id)');
        $statement->execute([
            'recipient_user_id' => (int) $data['recipient_user_id'],
            'type' => $data['type'],
            'message' => $data['message'],
            'related_type' => $data['related_type'] ?? null,
            'related_id' => $data['related_id'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function notifyUsersByRole(string $role, string $type, string $message, ?string $relatedType = null, ?string $relatedId = null): int
    {
        $statement = $this->db->prepare('SELECT id FROM users WHERE role = :role AND is_active = 1');
        $statement->execute(['role' => $role]);
        $count = 0;
        foreach ($statement->fetchAll(PDO::FETCH_COLUMN) as $userId) {
            $this->create([
                'recipient_user_id' => (int) $userId,
                'type' => $type,
                'message' => $message,
                'related_type' => $relatedType,
                'related_id' => $relatedId,
            ]);
            $count++;
        }
        return $count;
    }

    public function getUnreadForUser(int $userId): array
    {
        $statement = $this->db->prepare('SELECT * FROM notifications WHERE recipient_user_id = :user_id AND is_read = 0 ORDER BY created_at DESC');
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function markRead(int $id, int $userId): bool
    {
        $statement = $this->db->prepare('UPDATE notifications SET is_read = 1 WHERE id = :id AND recipient_user_id = :user_id');
        return $statement->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function countUnread(int $userId): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM notifications WHERE recipient_user_id = :user_id AND is_read = 0');
        $statement->execute(['user_id' => $userId]);
        return (int) $statement->fetchColumn();
    }
}