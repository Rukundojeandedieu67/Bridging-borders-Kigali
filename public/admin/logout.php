<?php
require_once __DIR__ . '/../../app/config.php';
if (isset($_SESSION['admin_id'])) { unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_role']); }
session_regenerate_id(true);
header('Location: login.php');
exit;
