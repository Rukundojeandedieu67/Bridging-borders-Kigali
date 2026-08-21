<?php
/**
 * One-time CLI setup only. Run from the project root after importing bbk_schema.sql:
 *   php database/setup_system_admin.php username email
 *
 * The password is read at runtime and is never stored in this file or logged.
 * Delete or move this script after the first System Admin has been created.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../app/Database.php';

$username = $argv[1] ?? '';
$email = $argv[2] ?? '';
if ($username === '') {
    $username = trim((string) readline('System Admin username: '));
}
if ($email === '') {
    $email = trim((string) readline('System Admin email: '));
}
$password = getenv('BBK_ADMIN_PASSWORD');
if ($password === false || $password === '') {
    $password = (string) readline('System Admin password (input will be visible): ');
}

if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
    fwrite(STDERR, "Username must be 3-50 characters and contain only letters, numbers, _, ., or -.\n");
    exit(1);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "A valid email address is required.\n");
    exit(1);
}
if (strlen($password) < 12) {
    fwrite(STDERR, "Password must be at least 12 characters.\n");
    exit(1);
}

try {
    $db = Database::connection();
    $tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $table = 'admin_users';
    $sql = 'INSERT INTO admin_users (username, password_hash) VALUES (:username, :password_hash)';

    if (in_array('users', $tables, true)) {
        $table = 'users';
        $sql = 'INSERT INTO users (username, email, password_hash, role, is_active) VALUES (:username, :email, :password_hash, :role, 1)';
    }

    $params = [
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ];

    if ($table === 'users') {
        $params['email'] = $email;
        $params['role'] = 'system_admin';
    }

    $statement = $db->prepare($sql);
    $statement->execute($params);
    fwrite(STDOUT, "System Admin created. Remove database/setup_system_admin.php after use.\n");
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    fwrite(STDERR, "Could not create the System Admin. Check the database and whether the username/email already exists.\n");
    exit(1);
}
