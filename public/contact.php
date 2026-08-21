<?php
require_once __DIR__ . '/../app/models/ContactMessage.php'; require_once __DIR__ . '/../app/models/SectionVisibility.php'; require_once __DIR__ . '/../app/helpers/validation.php'; require_once __DIR__ . '/../app/helpers/csrf.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) { $errors[] = 'Your form session expired. Please try again.'; }
    $name = clean_string($_POST['name'] ?? '', 100); $email = clean_string($_POST['email'] ?? '', 150); $message = clean_string($_POST['message'] ?? '', 3000);
    if (!$name || !is_valid_email($email) || !$message) { $errors[] = 'Please provide your name, a valid email, and a message.'; }
    if (!$errors) { (new ContactMessage())->create(compact('name', 'email', 'message')); header('Location: contact.php?success=1'); exit; }
}
$pageTitle = 'Get in touch'; require __DIR__ . '/../app/includes/header.php'; if (!SectionVisibility::isVisible('contact')) { require __DIR__ . '/../app/includes/footer.php'; exit; }
?>
<section class="page-section inner-page contact-page"><div class="section-label">08 / Contact</div><h1>Let's keep<br><em>talking.</em></h1><div class="contact-grid"><div><p class="lead">Have a story to share, a partnership to explore, or a question about BBK?</p><p>Reach the project team at<br><a class="text-link" href="mailto:hello@bridgingborderskigali.org">hello@bridgingborderskigali.org</a></p></div><div class="form-panel"><h2>Send a message.</h2><?php if (isset($_GET['success'])): ?><div class="success">Thank you for reaching out. We will respond soon.</div><?php endif; ?><?php if ($errors): ?><div class="form-error"><?= escaped(implode(' ', $errors)) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><label>Name<input name="name" value="<?= escaped($_POST['name'] ?? '') ?>" required></label><label>Email<input type="email" name="email" value="<?= escaped($_POST['email'] ?? '') ?>" required></label><label>Message<textarea name="message" rows="6" required><?= escaped($_POST['message'] ?? '') ?></textarea></label><button class="button button-coral" type="submit">Send message <span>↗</span></button></form></div></div></section>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>