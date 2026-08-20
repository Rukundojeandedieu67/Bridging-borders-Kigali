<?php
require_once __DIR__ . '/../Database.php';

final class Submission
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('INSERT INTO submissions (name, email, interest, message) VALUES (:name, :email, :interest, :message)');
        $statement->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT * FROM submissions ORDER BY created_at DESC')->fetchAll();
    }
}
