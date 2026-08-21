<?php
require_once __DIR__ . '/../app/helpers/validation.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/models/NewsletterSubscriber.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    http_response_code(400);
    exit('Invalid request.');
}

if (!empty($_POST['website'])) {
    header('Location: index.php');
    exit;
}

$email = clean_string($_POST['email'] ?? '', 150);
$returnTo = basename((string) ($_POST['return_to'] ?? 'index.php'));
$allowedPages = ['index.php', 'about.php', 'where-we-work.php', 'goals.php', 'methodology.php', 'timeline.php', 'stories.php', 'story.php', 'get-involved.php', 'contact.php'];
if (!in_array($returnTo, $allowedPages, true)) {
    $returnTo = 'index.php';
}

if (!is_valid_email($email)) {
    header('Location: ' . $returnTo . '?subscription_error=1');
    exit;
}

(new NewsletterSubscriber())->subscribe($email);
header('Location: ' . $returnTo . '?subscribed=1');
exit;