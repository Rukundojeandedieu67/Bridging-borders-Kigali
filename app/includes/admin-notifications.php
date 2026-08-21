<link rel="stylesheet" href="../assets/css/admin.css">
<?php
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../models/ActivityLog.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../models/User.php';

$adminUser = current_user();
$adminNotifications = [];
$adminActivity = [];
$adminUsers = [];
if ($adminUser !== null) {
    $notificationModel = new Notification();
    $adminNotifications = $notificationModel->getUnreadForUser($adminUser['id']);
    foreach ($adminNotifications as $notification) {
        $notificationModel->markRead((int) $notification['id'], $adminUser['id']);
    }
    $activityModel = new ActivityLog();
    $adminActivity = admin_is_system_admin()
        ? $activityModel->getAll()
        : $activityModel->getForUser($adminUser['id']);
    $adminActivity = array_slice($adminActivity, 0, 5);
    if (admin_is_system_admin()) {
        $adminUsers = (new User())->all();
    }
}
?>
<div class="admin-notification-bar">
    <span class="admin-role">Signed in as <?= escaped($adminUser['username'] ?? '') ?> (<?= escaped($adminUser['role'] ?? '') ?>)</span>
    <span class="notification-bell" aria-label="Notifications">Notifications <strong><?= count($adminNotifications) ?></strong></span>
</div>
<?php if (admin_is_system_admin()): ?><section class="admin-panel admin-controls"><h2>System controls</h2><p><a href="users.php">Manage users</a> <a href="settings.php">Appearance settings</a> <a href="sections.php">Section visibility</a> <a href="logs.php">Full activity log</a></p></section><section class="admin-panel admin-users-summary"><h2>Users</h2><div class="admin-table"><table><tr><th>Username</th><th>Role</th><th>Status</th></tr><?php foreach ($adminUsers as $user): ?><tr><td><?= escaped($user['username']) ?></td><td><?= escaped($user['role']) ?></td><td><?= (int) $user['is_active'] === 1 ? 'Active' : 'Inactive' ?></td></tr><?php endforeach; ?></table></div></section><?php endif; ?>
<?php if ($adminNotifications): ?><section class="admin-panel admin-notifications"><h2>Notifications</h2><?php foreach ($adminNotifications as $notification): ?><p><strong><?= escaped($notification['type']) ?></strong> <?= escaped($notification['message']) ?></p><?php endforeach; ?></section><?php endif; ?>
<section class="admin-panel admin-activity"><h2><?= admin_is_system_admin() ? 'Recent system activity' : 'Your recent activity' ?></h2><?php if ($adminActivity): ?><div class="admin-table"><table><tr><th>Action</th><th>Details</th><th>Time</th></tr><?php foreach ($adminActivity as $activity): ?><tr><td><?= escaped($activity['action']) ?></td><td><?= escaped($activity['details'] ?? '') ?></td><td><?= escaped($activity['created_at']) ?></td></tr><?php endforeach; ?></table></div><?php else: ?><div class="empty-state admin-empty">No activity recorded yet.</div><?php endif; ?></section>