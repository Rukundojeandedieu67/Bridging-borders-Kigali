<?php
require_once __DIR__ . '/../helpers/validation.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../models/SiteSetting.php';
require_once __DIR__ . '/../models/SectionVisibility.php';
$pageTitle = $pageTitle ?? 'Bridging Borders Kigali';
$backgroundType = SiteSetting::get('background_type') ?? 'color';
$backgroundValue = SiteSetting::get('background_value') ?? '#f8f7f2';
$accentColor = SiteSetting::get('accent_color') ?? '#e85c37';
$mainStyle = '--coral:' . (preg_match('/^#[0-9a-fA-F]{6}$/', $accentColor) ? $accentColor : '#e85c37') . ';';
if ($backgroundType === 'image' && $backgroundValue !== '') {
    $mainStyle .= 'background-image:url("' . str_replace(['"', "\n", "\r"], '', $backgroundValue) . '");background-size:cover;background-position:center;';
} elseif (preg_match('/^#[0-9a-fA-F]{6}$/', $backgroundValue)) {
    $mainStyle .= 'background-color:' . $backgroundValue . ';';
}
?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Bridging Borders Kigali amplifies migrant and refugee youth voices through digital storytelling.">
    <title><?= escaped($pageTitle) ?> | BBK</title>
    <link rel="icon" type="image/png" href="assets/img/bbk_logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<?php require __DIR__ . '/nav.php'; ?>
<main id="site-content" style="<?= escaped($mainStyle) ?>">
