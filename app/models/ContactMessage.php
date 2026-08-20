<?php
require_once __DIR__ . '/../Database.php';

final class ContactMessage
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)');
        $statement->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
    }
}
