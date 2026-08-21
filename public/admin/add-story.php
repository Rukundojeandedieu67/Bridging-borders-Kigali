<?php
require_once __DIR__ . '/../../app/config.php'; require_once __DIR__ . '/../../app/helpers/validation.php'; require_once __DIR__ . '/../../app/helpers/csrf.php'; require_once __DIR__ . '/../../app/helpers/auth.php';
admin_require_role(['system_admin', 'publisher']);
require_once __DIR__ . '/../../app/models/Story.php';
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
    if (!$errors) {
        (new Story())->create([
            'title' => $title,
            'type' => $type,
            'neighborhood' => $neighborhood,
            'description' => $description,
            'thumbnail_path' => $thumbnail_path,
            'media_url' => $media_url,
            'created_by' => (int) ($_SESSION['admin_id'] ?? 0),
            'is_hidden' => 0,
        ]);
        header('Location: dashboard.php');
        exit;
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Add story | BBK</title><link rel="stylesheet" href="../assets/css/styles.css"></head><body><main class="page-section admin-page"><a class="back-link" href="dashboard.php">← Dashboard</a><h1>Add a <em>story.</em></h1><div class="form-panel"><?php if ($errors): ?><div class="form-error"><?= escaped(implode(' ', $errors)) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><?= csrf_field() ?><label>Title<input name="title" value="<?= escaped($_POST['title'] ?? '') ?>" maxlength="150" required></label><div class="form-row"><label>Type<select name="type"><option value="video">Video</option><option value="photo_essay">Photo essay</option><option value="audio">Audio</option></select></label><label>Neighborhood<select name="neighborhood"><option>Kiyovu</option><option>Kimironko</option><option>Nyamirambo</option></select></label></div><label>Description<textarea name="description" rows="5"></textarea></label><label>Thumbnail image upload<input name="thumbnail_file" type="file" accept="image/jpeg,image/png,image/webp"><small>Optional. Used as the story thumbnail. Maximum 100 MB.</small></label><label>Media video upload<input name="media_file" type="file" accept="video/mp4,video/webm,video/ogg,video/quicktime,video/x-m4v,video/x-msvideo,video/x-matroska,video/3gpp"><small>Optional. MP4, WEBM, OGV, MOV, M4V, AVI, MKV, or 3GP. Maximum 100 MB.</small></label><label>Thumbnail path<input name="thumbnail_path" placeholder="assets/img/story.jpg"></label><label>Media URL<input name="media_url" type="url"></label><button class="button button-coral" type="submit">Publish story</button></form></div></main></body></html>