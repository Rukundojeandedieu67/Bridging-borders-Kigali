<?php
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/ActivityLog.php';
require_once __DIR__ . '/Notification.php';

final class User
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    public function findByUsername(string $username): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE username = :username');
        $statement->execute(['username' => $username]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    public function all(): array
    {
        return $this->db->query('SELECT id, username, email, role, is_active, must_change_password, created_at, created_by FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public function create(array $data, ?int $actorId = null): int
    {
        $statement = $this->db->prepare('INSERT INTO users (username, email, password_hash, role, is_active, must_change_password, created_by) VALUES (:username, :email, :password_hash, :role, 1, :must_change_password, :created_by)');
        $statement->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'] ?? password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'] ?? 'publisher',
            'must_change_password' => (int) ($data['must_change_password'] ?? 0),
            'created_by' => $actorId,
        ]);
        $id = (int) $this->db->lastInsertId();
        if ($actorId !== null) {
            ActivityLog::log($actorId, 'create_user', 'user', (string) $id, 'Created account ' . $data['username'], $this->db);
        }
        (new Notification($this->db))->create(['recipient_user_id' => $id, 'type' => 'account_created', 'message' => 'Your BBK account has been created. Sign in to continue setup.', 'related_type' => 'user', 'related_id' => (string) $id]);
        return $id;
    }

    public function updateRole(int $id, string $role, int $actorId): bool
    {
        if (!in_array($role, ['system_admin', 'publisher'], true)) {
            throw new InvalidArgumentException('Invalid user role.');
        }
        $statement = $this->db->prepare('UPDATE users SET role = :role WHERE id = :id');
        $updated = $statement->execute(['role' => $role, 'id' => $id]);
        if ($updated) {
            ActivityLog::log($actorId, 'change_role', 'user', (string) $id, 'Changed user role to ' . $role, $this->db);
            (new Notification($this->db))->create(['recipient_user_id' => $id, 'type' => 'role_changed', 'message' => 'Your BBK role is now ' . $role . '.', 'related_type' => 'user', 'related_id' => (string) $id]);
        }
        return $updated;
    }

    public function setActive(int $id, bool $active, int $actorId): bool
    {
        $statement = $this->db->prepare('UPDATE users SET is_active = :is_active WHERE id = :id');
        $updated = $statement->execute(['is_active' => $active ? 1 : 0, 'id' => $id]);
        if ($updated) {
            ActivityLog::log($actorId, $active ? 'activate_user' : 'deactivate_user', 'user', (string) $id, null, $this->db);
        }
        return $updated;
    }

    public function resetPassword(int $id, string $temporaryPassword, int $actorId): bool
    {
        $statement = $this->db->prepare('UPDATE users SET password_hash = :password_hash, must_change_password = 1 WHERE id = :id');
        $updated = $statement->execute(['password_hash' => password_hash($temporaryPassword, PASSWORD_DEFAULT), 'id' => $id]);
        if ($updated) {
            ActivityLog::log($actorId, 'reset_password', 'user', (string) $id, 'Reset user password and required a password change', $this->db);
            (new Notification($this->db))->create(['recipient_user_id' => $id, 'type' => 'password_reset', 'message' => 'Your password was reset. Sign in and change it before continuing.', 'related_type' => 'user', 'related_id' => (string) $id]);
        }
        return $updated;
    }

    public function delete(int $id, int $actorId): bool
    {
        $statement = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $deleted = $statement->execute(['id' => $id]);
        if ($deleted) {
            ActivityLog::log($actorId, 'delete_user', 'user', (string) $id, 'Deleted user account', $this->db);
        }
        return $deleted;
    }
}