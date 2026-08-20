<?php
require_once __DIR__ . '/../Database.php';

final class Story
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    public function getAll(array $filters = []): array
    {
        $conditions = [];
        $params = [];
        $allowedTypes = ['video', 'photo_essay', 'audio'];
        $allowedNeighborhoods = ['Kiyovu', 'Kimironko', 'Nyamirambo'];

        if (in_array($filters['type'] ?? null, $allowedTypes, true)) {
            $conditions[] = 'type = :type';
            $params['type'] = $filters['type'];
        }
        if (in_array($filters['neighborhood'] ?? null, $allowedNeighborhoods, true)) {
            $conditions[] = 'neighborhood = :neighborhood';
            $params['neighborhood'] = $filters['neighborhood'];
        }

        $sql = 'SELECT id, title, type, neighborhood, description, thumbnail_path, media_url, created_at FROM stories';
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
        $statement = $this->db->prepare('SELECT * FROM stories WHERE id = :id');
        $statement->execute(['id' => $id]);
        $story = $statement->fetch();
        return $story ?: null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('INSERT INTO stories (title, type, neighborhood, description, thumbnail_path, media_url) VALUES (:title, :type, :neighborhood, :description, :thumbnail_path, :media_url)');
        $statement->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $statement = $this->db->prepare('UPDATE stories SET title = :title, type = :type, neighborhood = :neighborhood, description = :description, thumbnail_path = :thumbnail_path, media_url = :media_url WHERE id = :id');
        return $statement->execute($data);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM stories WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }
}
