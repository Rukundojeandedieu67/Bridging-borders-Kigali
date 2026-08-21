<?php
require_once __DIR__ . '/../../app/models/AdminUser.php'; require_once __DIR__ . '/../../app/models/User.php'; require_once __DIR__ . '/../../app/models/ActivityLog.php'; require_once __DIR__ . '/../../app/helpers/validation.php'; require_once __DIR__ . '/../../app/helpers/csrf.php';
if (isset($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = ''; $lockedUntil = (int) ($_SESSION['admin_locked_until'] ?? 0); $now = time();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($lockedUntil > $now) { $error = 'Too many failed attempts. Please try again in a few minutes.'; }
    elseif (!csrf_verify()) { $error = 'Your login session expired. Please try again.'; }
    else {
        $username = clean_string($_POST['username'] ?? '', 50); $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $admin = $username ? (new AdminUser())->findByUsername($username) : null;
        if ($admin && password_verify($password, $admin['password_hash'])) {
            $role = $admin['role'] ?? 'system_admin';
            if (($role !== 'system_admin') && ($role !== 'publisher')) {
                $role = 'publisher';
            }
            session_regenerate_id(true);
            unset($_SESSION['admin_failed_attempts'], $_SESSION['admin_locked_until']);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_role'] = $role;
            if (isset($admin['role'])) { ActivityLog::log((int) $admin['id'], 'login', 'user', (string) $admin['id'], 'Successful admin login'); }
            header('Location: dashboard.php');
            exit;
        }
        $failedUser = $username ? (new User())->findByUsername($username) : null;
        if ($failedUser) { ActivityLog::log((int) $failedUser['id'], 'login_failed', 'user', (string) $failedUser['id'], 'Failed login attempt'); }
        $_SESSION['admin_failed_attempts'] = ((int) ($_SESSION['admin_failed_attempts'] ?? 0)) + 1;
        if ($_SESSION['admin_failed_attempts'] >= 5) { $_SESSION['admin_locked_until'] = time() + 300; }
        $error = 'Invalid username or password.';
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>BBK Admin</title><link rel="icon" type="image/png" href="../assets/img/bbk_logo.png"><link rel="stylesheet" href="../assets/css/styles.css"></head><body><main class="page-section admin-login"><div class="form-panel"><img src="../assets/img/bbk_logo.png" width="70" alt="BBK logo"><h1>BBK <em>admin.</em></h1><?php if ($error): ?><div class="form-error"><?= escaped($error) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><label>Username<input name="username" autocomplete="username" required></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button class="button button-coral" type="submit">Sign in</button></form></div></main></body></html>