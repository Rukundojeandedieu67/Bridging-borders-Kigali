<?php
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/Notification.php';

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
        $id = (int) $this->db->lastInsertId();
        (new Notification($this->db))->notifyUsersByRole('system_admin', 'new_submission', 'A new get-involved submission was received.', 'submission', (string) $id);
        return $id;
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT * FROM submissions ORDER BY created_at DESC')->fetchAll();
    }
}
