<?php
require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/helpers/validation.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/models/User.php';
require_role('system_admin');

$actor = current_user();
$model = new User();
$errors = [];
$success = $_GET['success'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = 'Your form session expired. Please try again.';
    } else {
        try {
            $action = $_POST['action'] ?? '';
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            if ($action === 'create') {
                $username = clean_string($_POST['username'] ?? '', 50);
                $email = clean_string($_POST['email'] ?? '', 150);
                $password = (string) ($_POST['password'] ?? '');
                $role = $_POST['role'] ?? 'publisher';
                if (!$username || !is_valid_email($email) || strlen($password) < 12 || !in_array($role, ['system_admin', 'publisher'], true)) {
                    throw new InvalidArgumentException('Provide a valid username, email, 12-character password, and role.');
                }
                $model->create(compact('username', 'email', 'password', 'role'), $actor['id']);
            } elseif ($id && $action === 'role') {
                $model->updateRole($id, (string) ($_POST['role'] ?? ''), $actor['id']);
            } elseif ($id && $action === 'active') {
                $model->setActive($id, ($_POST['active'] ?? '') === '1', $actor['id']);
            } elseif ($id && $action === 'reset') {
                $temporaryPassword = bin2hex(random_bytes(8));
                $model->resetPassword($id, $temporaryPassword, $actor['id']);
                $success = 'Temporary password: ' . $temporaryPassword;
            } elseif ($id && $id !== $actor['id'] && $action === 'delete') {
                $model->delete($id, $actor['id']);
            }
            if ($success === '') {
                header('Location: users.php?success=1');
                exit;
            }
        } catch (Throwable $exception) {
            $errors[] = $exception instanceof InvalidArgumentException ? $exception->getMessage() : 'The account action could not be completed.';
            error_log($exception->getMessage());
        }
    }
}
$users = $model->all();
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Users | BBK</title><link rel="stylesheet" href="../assets/css/styles.css"></head><body><main class="page-section admin-page"><a class="back-link" href="dashboard.php">← Dashboard</a><div class="admin-header"><div><div class="section-label">System administration</div><h1>Users.</h1></div></div><?php if ($errors): ?><div class="form-error"><?= escaped(implode(' ', $errors)) ?></div><?php elseif ($success): ?><div class="success"><?= escaped($success === '1' ? 'Account action completed.' : $success) ?></div><?php endif; ?><section class="admin-panel"><h2>Create account</h2><form method="post" class="form-panel"><?= csrf_field() ?><input type="hidden" name="action" value="create"><div class="form-row"><label>Username<input name="username" required maxlength="50"></label><label>Email<input type="email" name="email" required></label></div><div class="form-row"><label>Temporary password<input type="password" name="password" minlength="12" required></label><label>Role<select name="role"><option value="publisher">Publisher</option><option value="system_admin">System Admin</option></select></label></div><button class="button button-coral" type="submit">Create account</button></form></section><section class="admin-panel"><h2>Accounts</h2><div class="admin-table"><table><tr><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr><?php foreach ($users as $user): ?><tr><td><?= escaped($user['username']) ?></td><td><?= escaped($user['email']) ?></td><td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="role"><input type="hidden" name="id" value="<?= (int) $user['id'] ?>"><select name="role"><option value="publisher" <?= $user['role'] === 'publisher' ? 'selected' : '' ?>>Publisher</option><option value="system_admin" <?= $user['role'] === 'system_admin' ? 'selected' : '' ?>>System Admin</option></select><button type="submit">Save</button></form></td><td><?= (int) $user['is_active'] === 1 ? 'Active' : 'Inactive' ?></td><td class="table-actions"><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="active"><input type="hidden" name="id" value="<?= (int) $user['id'] ?>"><input type="hidden" name="active" value="<?= (int) $user['is_active'] === 1 ? '0' : '1' ?>"><button type="submit"><?= (int) $user['is_active'] === 1 ? 'Deactivate' : 'Activate' ?></button></form><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="reset"><input type="hidden" name="id" value="<?= (int) $user['id'] ?>"><button type="submit">Reset password</button></form><?php if ((int) $user['id'] !== $actor['id']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $user['id'] ?>"><button type="submit">Delete</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div></section></main></body></html>