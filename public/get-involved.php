<?php
require_once __DIR__ . '/../app/models/Submission.php';
require_once __DIR__ . '/../app/helpers/validation.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) { $errors[] = 'Your form session expired. Please try again.'; }
    $name = clean_string($_POST['name'] ?? '', 100); $email = clean_string($_POST['email'] ?? '', 150); $interest = $_POST['interest'] ?? ''; $message = clean_string($_POST['message'] ?? '', 3000);
    if (!$name || !is_valid_email($email) || !is_allowed_value($interest, ['volunteer', 'partner', 'donor']) || !$message) { $errors[] = 'Please complete every field with a valid email address.'; }
    if (!$errors) { (new Submission())->create(compact('name', 'email', 'interest', 'message')); header('Location: get-involved.php?success=1'); exit; }
}
$pageTitle = 'Get involved'; require __DIR__ . '/../app/includes/header.php';
?>
<section class="page-section inner-page"><div class="section-label">07 / Add your voice</div><h1>There is a place<br>for <em>you here.</em></h1><div class="involvement-grid"><article><span>01</span><h3>Volunteer / Mentor</h3><p>Share a skill, guide a young storyteller, or help a story find its audience.</p></article><article><span>02</span><h3>Partner with us</h3><p>Work alongside BBK as an NGO, media house, UNHCR partner, or community organization.</p></article><article><span>03</span><h3>Support the project</h3><p>Help fund the tools, workshops, and community events that keep these voices moving.</p></article></div><div class="form-panel"><h2>Start a conversation.</h2><?php if (isset($_GET['success'])): ?><div class="success">Thank you. We will be in touch soon.</div><?php endif; ?><?php if ($errors): ?><div class="form-error"><?= escaped(implode(' ', $errors)) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="form-row"><label>Name<input name="name" value="<?= escaped($_POST['name'] ?? '') ?>" required></label><label>Email<input type="email" name="email" value="<?= escaped($_POST['email'] ?? '') ?>" required></label></div><label>How would you like to help?<select name="interest" required><option value="">Choose one</option><option value="volunteer">Volunteer / mentor</option><option value="partner">Partner organization</option><option value="donor">Support the project</option></select></label><label>Message<textarea name="message" rows="5" required><?= escaped($_POST['message'] ?? '') ?></textarea></label><button class="button button-coral" type="submit">Send inquiry <span>↗</span></button></form></div></section>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>