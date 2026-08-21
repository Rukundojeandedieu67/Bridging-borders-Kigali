<?php
require_once __DIR__ . '/../app/models/Story.php'; require_once __DIR__ . '/../app/models/SectionVisibility.php';
$type = $_GET['type'] ?? '';
$neighborhood = $_GET['neighborhood'] ?? '';
$allowedTypes = ['video', 'photo_essay', 'audio'];
$allowedNeighborhoods = ['Kiyovu', 'Kimironko', 'Nyamirambo'];
$stories = (new Story())->getAll(['type' => $type, 'neighborhood' => $neighborhood], null, false);
$pageTitle = 'Voices from Kigali';
require __DIR__ . '/../app/includes/header.php';
if (!SectionVisibility::isVisible('stories')) { require __DIR__ . '/../app/includes/footer.php'; exit; }
?>
<section class="page-section inner-page"><div class="section-label">06 / Digital storytelling hub</div><h1>Voices from<br><em>Kigali.</em></h1><p class="lead narrow">Stories made by young people who know this city from the inside.</p><form class="filters" method="get"><label>Story type<select name="type"><option value="">All formats</option><?php foreach ($allowedTypes as $option): ?><option value="<?= escaped($option) ?>" <?= $type === $option ? 'selected' : '' ?>><?= escaped(str_replace('_', ' ', $option)) ?></option><?php endforeach; ?></select></label><label>Neighborhood<select name="neighborhood"><option value="">All neighborhoods</option><?php foreach ($allowedNeighborhoods as $option): ?><option value="<?= escaped($option) ?>" <?= $neighborhood === $option ? 'selected' : '' ?>><?= escaped($option) ?></option><?php endforeach; ?></select></label><button class="button button-coral" type="submit">Filter stories</button></form><div class="story-grid full-stories"><?php foreach ($stories as $story): ?><article class="story-card reveal"><a href="story.php?id=<?= (int) $story['id'] ?>"><div class="story-image"><img src="<?= escaped($story['thumbnail_path'] ?: 'assets/img/bbk_logo.png') ?>" alt=""><span><?= escaped(str_replace('_', ' ', $story['type'])) ?></span></div><div class="story-card-body"><p><?= escaped($story['neighborhood']) ?></p><h3><?= escaped($story['title']) ?></h3><p class="story-description"><?= escaped($story['description']) ?></p><span class="story-arrow">↗</span></div></a></article><?php endforeach; if (!$stories): ?><div class="empty-state">No stories match those filters yet.</div><?php endif; ?></div></section>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>
