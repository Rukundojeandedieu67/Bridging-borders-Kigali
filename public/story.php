<?php
require_once __DIR__ . '/../app/models/Story.php';
require_once __DIR__ . '/../app/helpers/validation.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$story = $id ? (new Story())->getById($id) : null;
if (!$story) { http_response_code(404); exit('Story not found.'); }
if (((int) ($story['is_hidden'] ?? 0) === 1) && !admin_can_manage_story((int) ($story['created_by'] ?? 0))) {
    http_response_code(404);
    exit('Story not found.');
}
$pageTitle = $story['title'];
$mediaPath = (string) ($story['media_url'] ?? '');
$isLocalVideo = $story['type'] === 'video' && str_starts_with($mediaPath, 'uploads/stories/');
$videoMimeTypes = ['mp4' => 'video/mp4', 'webm' => 'video/webm', 'ogv' => 'video/ogg', 'mov' => 'video/quicktime', 'm4v' => 'video/x-m4v', 'avi' => 'video/x-msvideo', 'mkv' => 'video/x-matroska', '3gp' => 'video/3gpp'];
$videoExtension = strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION));
$videoMime = $videoMimeTypes[$videoExtension] ?? 'video/mp4';
require __DIR__ . '/../app/includes/header.php';
?>
<section class="page-section story-detail"><a class="back-link" href="stories.php">← Back to stories</a><div class="section-label"><?= escaped($story['neighborhood']) ?> / <?= escaped(str_replace('_', ' ', $story['type'])) ?></div><h1><?= escaped($story['title']) ?></h1><div class="detail-grid"><div class="detail-media"><?php if ($isLocalVideo): ?><video controls preload="metadata"><source src="<?= escaped($mediaPath) ?>" type="<?= escaped($videoMime) ?>">Your browser does not support video playback.</video><?php else: ?><img src="<?= escaped($story['thumbnail_path'] ?: 'assets/img/bbk_logo.png') ?>" alt="<?= escaped($story['title']) ?>"><?php endif; ?><span><?= escaped(ucwords(str_replace('_', ' ', $story['type']))) ?></span></div><div><p class="lead"><?= escaped($story['description']) ?></p><?php if ($story['media_url'] && !$isLocalVideo): ?><a class="button button-coral" href="<?= escaped($story['media_url']) ?>" target="_blank" rel="noopener">Open the media <span>↗</span></a><?php elseif (!$story['media_url']): ?><p class="media-note">The full media piece will be available here when this story is published.</p><?php endif; ?></div></div></section>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>