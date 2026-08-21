<?php
function current_user(): ?array
{
    if (!isset($_SESSION['admin_id'], $_SESSION['admin_role'])) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['admin_id'],
        'username' => (string) ($_SESSION['admin_username'] ?? ''),
        'role' => (string) $_SESSION['admin_role'],
    ];
}

function require_role(string ...$allowedRoles): void
{
    $user = current_user();
    if ($user === null) {
        header('Location: login.php');
        exit;
    }

    if (!in_array($user['role'], $allowedRoles, true)) {
        http_response_code(403);
        exit('Not authorized.');
    }
}

function admin_current_role(): string
{
    $role = $_SESSION['admin_role'] ?? '';
    if ($role === '') {
        return isset($_SESSION['admin_id']) ? 'system_admin' : '';
    }

    if (!in_array($role, ['system_admin', 'publisher'], true)) {
        return '';
    }

    return $role;
}

function admin_is_system_admin(): bool
{
    return admin_current_role() === 'system_admin';
}

function admin_can_manage_content(): bool
{
    return in_array(admin_current_role(), ['system_admin', 'publisher'], true);
}

function admin_can_manage_story(?int $storyOwnerId): bool
{
    $role = admin_current_role();
    if ($role === 'system_admin') {
        return true;
    }

    if ($role === 'publisher') {
        return $storyOwnerId !== null && (int) ($_SESSION['admin_id'] ?? 0) === (int) $storyOwnerId;
    }

    return false;
}

function admin_require_role(array $allowedRoles): void
{
    require_role(...$allowedRoles);
}
