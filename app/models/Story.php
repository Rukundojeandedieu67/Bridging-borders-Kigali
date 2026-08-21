<?php
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/ActivityLog.php';
require_once __DIR__ . '/Notification.php';

final class Story
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
        $this->ensureColumns();
    }

    private function ensureColumns(): void
    {
        $columns = $this->db->query("SHOW COLUMNS FROM stories")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('created_by', $columns, true)) {
            $this->db->exec('ALTER TABLE stories ADD COLUMN created_by INT UNSIGNED NULL AFTER neighborhood');
        }
        if (!in_array('is_hidden', $columns, true)) {
            $this->db->exec('ALTER TABLE stories ADD COLUMN is_hidden TINYINT(1) NOT NULL DEFAULT 0 AFTER created_by');
        }
    }

    public function getAll(array $filters = [], ?int $ownerId = null, bool $includeHidden = false): array
    {
        $conditions = [];
        $params = [];
        $allowedTypes = ['video', 'photo_essay', 'audio'];
        $allowedNeighborhoods = ['Kiyovu', 'Kimironko', 'Nyamirambo'];

        if (!$includeHidden) {
            $conditions[] = 'is_hidden = 0';
        }
        if ($ownerId !== null) {
            $conditions[] = 'created_by = :created_by';
            $params['created_by'] = $ownerId;
        }
        if (in_array($filters['type'] ?? null, $allowedTypes, true)) {
            $conditions[] = 'type = :type';
            $params['type'] = $filters['type'];
        }
        if (in_array($filters['neighborhood'] ?? null, $allowedNeighborhoods, true)) {
            $conditions[] = 'neighborhood = :neighborhood';
            $params['neighborhood'] = $filters['neighborhood'];
        }

        $sql = 'SELECT id, title, type, neighborhood, description, thumbnail_path, media_url, created_by, is_hidden, created_at FROM stories';
        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY created_at DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, title, type, neighborhood, description, thumbnail_path, media_url, created_by, is_hidden, created_at FROM stories WHERE id = :id');
        $statement->execute(['id' => $id]);
        $story = $statement->fetch();
        return $story ?: null;
    }

    public function create(array $data): int
    {
        $this->ensureColumns();
        $statement = $this->db->prepare('INSERT INTO stories (title, type, neighborhood, description, thumbnail_path, media_url, created_by, is_hidden) VALUES (:title, :type, :neighborhood, :description, :thumbnail_path, :media_url, :created_by, :is_hidden)');
        $statement->execute([
            'title' => $data['title'],
            'type' => $data['type'],
            'neighborhood' => $data['neighborhood'],
            'description' => $data['description'],
            'thumbnail_path' => $data['thumbnail_path'] ?? '',
            'media_url' => $data['media_url'] ?? '',
            'created_by' => $data['created_by'] ?? null,
            'is_hidden' => (int) ($data['is_hidden'] ?? 0),
        ]);
        $id = (int) $this->db->lastInsertId();
        $actorId = (int) ($data['created_by'] ?? 0);
        if ($actorId > 0) {
            ActivityLog::log($actorId, 'create_story', 'story', (string) $id, 'Created story ' . $data['title'], $this->db);
            $user = $this->db->prepare('SELECT username, role FROM users WHERE id = :id');
            $user->execute(['id' => $actorId]);
            $actor = $user->fetch();
            if (($actor['role'] ?? '') === 'publisher') {
                (new Notification($this->db))->notifyUsersByRole('system_admin', 'new_story', ($actor['username'] ?? 'A publisher') . ' published a new story.', 'story', (string) $id);
            }
        }
        return $id;
    }

    public function update(int $id, array $data, ?int $actorId = null): bool
    {
        $this->ensureColumns();
        $data['id'] = $id;
        $statement = $this->db->prepare('UPDATE stories SET title = :title, type = :type, neighborhood = :neighborhood, description = :description, thumbnail_path = :thumbnail_path, media_url = :media_url, is_hidden = :is_hidden WHERE id = :id');
        $updated = $statement->execute([
            'title' => $data['title'],
            'type' => $data['type'],
            'neighborhood' => $data['neighborhood'],
            'description' => $data['description'],
            'thumbnail_path' => $data['thumbnail_path'] ?? '',
            'media_url' => $data['media_url'] ?? '',
            'is_hidden' => (int) ($data['is_hidden'] ?? 0),
            'id' => $id,
        ]);
        if ($updated && $actorId !== null) {
            ActivityLog::log($actorId, 'update_story', 'story', (string) $id, 'Updated story ' . $data['title'], $this->db);
        }
        return $updated;
    }

    public function delete(int $id, ?int $actorId = null): bool
    {
        $statement = $this->db->prepare('DELETE FROM stories WHERE id = :id');
        $deleted = $statement->execute(['id' => $id]);
        if ($deleted && $actorId !== null) {
            ActivityLog::log($actorId, 'delete_story', 'story', (string) $id, 'Deleted story', $this->db);
        }
        return $deleted;
    }

    public function belongsToUser(int $id, int $userId): bool
    {
        $statement = $this->db->prepare('SELECT id FROM stories WHERE id = :id AND created_by = :created_by');
        $statement->execute(['id' => $id, 'created_by' => $userId]);
        return (bool) $statement->fetch();
    }
}
