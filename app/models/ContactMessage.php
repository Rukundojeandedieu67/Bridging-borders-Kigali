<?php
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/Notification.php';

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
        $id = (int) $this->db->lastInsertId();
        (new Notification($this->db))->notifyUsersByRole('system_admin', 'new_contact_message', 'A new contact message was received.', 'contact_message', (string) $id);
        return $id;
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
    }
}
