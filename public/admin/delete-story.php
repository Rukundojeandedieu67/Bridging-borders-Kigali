<?php
require_once __DIR__ . '/../../app/config.php'; require_once __DIR__ . '/../../app/helpers/validation.php'; require_once __DIR__ . '/../../app/helpers/csrf.php'; require_once __DIR__ . '/../../app/helpers/auth.php';
admin_require_role(['system_admin', 'publisher']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) { http_response_code(400); exit('Invalid request.'); }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT); if ($id) { require_once __DIR__ . '/../../app/models/Story.php'; $story = (new Story())->getById($id); if ($story && admin_can_manage_story((int) ($story['created_by'] ?? 0))) { (new Story())->delete($id, (int) ($_SESSION['admin_id'] ?? 0)); } else { http_response_code(403); exit('You do not have access to delete this story.'); } }
header('Location: dashboard.php'); exit;
