<?php
require_once __DIR__ . '/../../app/config.php'; require_once __DIR__ . '/../../app/helpers/validation.php'; require_once __DIR__ . '/../../app/helpers/csrf.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) { http_response_code(400); exit('Invalid request.'); }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT); if ($id) { require_once __DIR__ . '/../../app/models/Story.php'; (new Story())->delete($id); }
header('Location: dashboard.php'); exit;
