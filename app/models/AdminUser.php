<?php
require_once __DIR__ . '/../Database.php';

final class AdminUser
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    public function findByUsername(string $username): ?array
    {
        $statement = $this->db->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = :username');
        $statement->execute(['username' => $username]);
        $admin = $statement->fetch();
        return $admin ?: null;
    }
}
