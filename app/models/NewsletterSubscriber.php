<?php
require_once __DIR__ . '/../Database.php';

final class NewsletterSubscriber
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
        $this->ensureTable();
    }

    private function ensureTable(): void
    {
        $this->db->exec('CREATE TABLE IF NOT EXISTS newsletter_subscribers (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(150) UNIQUE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_newsletter_subscribers_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    }

    public function subscribe(string $email): bool
    {
        $statement = $this->db->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (:email)');
        $statement->execute(['email' => $email]);
        return $statement->rowCount() > 0;
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT email, created_at FROM newsletter_subscribers ORDER BY created_at DESC')->fetchAll();
    }
}