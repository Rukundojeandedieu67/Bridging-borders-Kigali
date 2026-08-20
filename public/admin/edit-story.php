<?php
require_once __DIR__ . '/../../app/config.php'; require_once __DIR__ . '/../../app/helpers/validation.php'; require_once __DIR__ . '/../../app/helpers/csrf.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../../app/models/Story.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT); $model = new Story(); $story = $id ? $model->getById($id) : null; if (!$story) { http_response_code(404); exit('Story not found.'); }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) { $errors[] = 'Your form session expired. Please try again.'; }
    $title = clean_string($_POST['title'] ?? '', 150); $type = $_POST['type'] ?? ''; $neighborhood = $_POST['neighborhood'] ?? ''; $description = clean_string($_POST['description'] ?? '', 3000); $thumbnail_path = clean_string($_POST['thumbnail_path'] ?? '', 255); $media_url = clean_string($_POST['media_url'] ?? '', 255);
    if (!$title || !is_allowed_value($type, ['video', 'photo_essay', 'audio']) || !is_allowed_value($neighborhood, ['Kiyovu', 'Kimironko', 'Nyamirambo'])) { $errors[] = 'Please complete the required fields.'; }
    if (!$errors) {
        if (($type !== 'video') && isset($_FILES['media_file']) && ($_FILES['media_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) { $errors[] = 'Uploaded media files are only supported for video stories.'; }
        if (!$errors) {
            $uploadedThumbnail = upload_story_file($_FILES['thumbnail_file'] ?? null, 'image', $errors);
            $uploadedMedia = upload_story_file($_FILES['media_file'] ?? null, 'video', $errors);
            if ($uploadedThumbnail !== null) { $thumbnail_path = $uploadedThumbnail; }
            if ($uploadedMedia !== null) { $media_url = $uploadedMedia; }
        }
    }
    if (!$errors) { $model->update($id, compact('title', 'type', 'neighborhood', 'description', 'thumbnail_path', 'media_url')); header('Location: dashboard.php'); exit; }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit story | BBK</title><link rel="stylesheet" href="../assets/css/styles.css"></head><body><main class="page-section admin-page"><a class="back-link" href="dashboard.php">← Dashboard</a><h1>Edit <em>story.</em></h1><div class="form-panel"><?php if ($errors): ?><div class="form-error"><?= escaped(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><?= csrf_field() ?><label>Title<input name="title" value="<?= escaped($story['title']) ?>" maxlength="150" required></label><div class="form-row"><label>Type<select name="type"><option value="video" <?= $story['type'] === 'video' ? 'selected' : '' ?>>Video</option><option value="photo_essay" <?= $story['type'] === 'photo_essay' ? 'selected' : '' ?>>Photo essay</option><option value="audio" <?= $story['type'] === 'audio' ? 'selected' : '' ?>>Audio</option></select></label><label>Neighborhood<select name="neighborhood"><?php foreach (['Kiyovu', 'Kimironko', 'Nyamirambo'] as $place): ?><option <?= $story['neighborhood'] === $place ? 'selected' : '' ?>><?= escaped($place) ?></option><?php endforeach; ?></select></label></div><label>Description<textarea name="description" rows="5"><?= escaped($story['description']) ?></textarea></label><label>Thumbnail image upload<input name="thumbnail_file" type="file" accept="image/jpeg,image/png,image/webp"><small>Optional replacement. Used as the story thumbnail. Maximum 100 MB.</small></label><label>Media video upload<input name="media_file" type="file" accept="video/mp4,video/webm,video/ogg,video/quicktime,video/x-m4v,video/x-msvideo,video/x-matroska,video/3gpp"><small>Optional replacement. MP4, WEBM, OGV, MOV, M4V, AVI, MKV, or 3GP. Maximum 100 MB.</small></label><label>Thumbnail path<input name="thumbnail_path" value="<?= escaped($story['thumbnail_path']) ?>"></label><label>Media URL<input name="media_url" type="url" value="<?= escaped($story['media_url']) ?>"></label><button class="button button-coral" type="submit">Save changes</button></form></div></main></body></html>