<?php
require_once __DIR__ . '/../Database.php';

final class ActivityLog
{
    public static function log(int $userId, string $action, ?string $targetType = null, ?string $targetId = null, ?string $details = null, ?PDO $db = null): int
    {
        $db ??= Database::connection();
        $statement = $db->prepare('INSERT INTO activity_logs (user_id, action, target_type, target_id, details, ip_address) VALUES (:user_id, :action, :target_type, :target_id, :details, :ip_address)');
        $statement->execute([
            'user_id' => $userId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'details' => $details,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
        return (int) $db->lastInsertId();
    }

    public function getAll(array $filters = []): array
    {
        $db = Database::connection();
        $conditions = [];
        $params = [];
        if (isset($filters['user_id']) && filter_var($filters['user_id'], FILTER_VALIDATE_INT) !== false) {
            $conditions[] = 'user_id = :user_id';
            $params['user_id'] = (int) $filters['user_id'];
        }
        if (!empty($filters['action'])) {
            $conditions[] = 'action = :action';
            $params['action'] = (string) $filters['action'];
        }
        $sql = 'SELECT * FROM activity_logs';
        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY created_at DESC';
        $statement = $db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function getForUser(int $userId): array
    {
        return $this->getAll(['user_id' => $userId]);
    }
}