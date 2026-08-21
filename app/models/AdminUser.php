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
        $tables = ['users', 'admin_users'];

        foreach ($tables as $table) {
            try {
                $query = 'SELECT id, username, password_hash FROM ' . $table . ' WHERE username = :username';
                if ($table === 'users') {
                    $query = 'SELECT id, username, email, password_hash, role, is_active FROM ' . $table . ' WHERE username = :username AND is_active = 1';
                }

                $statement = $this->db->prepare($query);
                $statement->execute(['username' => $username]);
                $admin = $statement->fetch();
                if ($admin) {
                    return $admin;
                }
            } catch (PDOException $exception) {
                if ($table === 'users') {
                    throw $exception;
                }
            }
        }

        return null;
    }
}
