<?php
/**
 * Page header — set $page_title, $meta_description, $canonical_path, $og_image before including.
 */
require_once __DIR__ . '/config.php';

$page_title = $page_title ?? ($org_name . ' | Nasha Mukti Kendra Shamli');
$meta_description = $meta_description ?? 'Rana Ji Nasha Mukti Yog Evam Meditation Trust in Shamli offers addiction recovery support, counselling, rehabilitation, yoga and meditation.';
$canonical_path = $canonical_path ?? '';
$og_image = $og_image ?? img_src('assets/images/og-default.jpg');
$og_type = $og_type ?? 'website';
$body_class = $body_class ?? '';
$robots = $robots ?? 'index, follow';

if (str_starts_with((string) $og_image, 'http')) {
    $og_image_url = $og_image;
} else {
    $og_image_url = $site_url . '/' . ltrim((string) $og_image, '/');
}

$canonical_url = $site_url . '/' . ltrim((string) $canonical_path, '/');
if ($canonical_path === '' || $canonical_path === 'index.php') {
    $canonical_url = $site_url . '/';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($meta_description) ?>">
  <meta name="robots" content="<?= e($robots) ?>">
  <link rel="canonical" href="<?= e($canonical_url) ?>">

  <meta property="og:title" content="<?= e($page_title) ?>">
  <meta property="og:description" content="<?= e($meta_description) ?>">
  <meta property="og:image" content="<?= e($og_image_url) ?>">
  <meta property="og:type" content="<?= e($og_type) ?>">
  <meta property="og:url" content="<?= e($canonical_url) ?>">
  <meta property="og:locale" content="en_IN">
  <meta property="og:site_name" content="<?= e($org_name) ?>">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($page_title) ?>">
  <meta name="twitter:description" content="<?= e($meta_description) ?>">
  <meta name="twitter:image" content="<?= e($og_image_url) ?>">

  <meta name="geo.region" content="IN-UP">
  <meta name="geo.placename" content="Shamli">
  <meta name="theme-color" content="#0F3D2E">
  <link rel="icon" type="image/jpeg" href="<?= e(base_url('assets/images/logo.jpg')) ?>">
  <link rel="apple-touch-icon" href="<?= e(base_url('assets/images/logo.jpg')) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Outfit:wght@300;400;500;600;700&family=Noto+Sans+Devanagari:wght@500;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>?v=20260918e">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/responsive.css')) ?>?v=20260918e">

  <?php if (!empty($schema_json)): ?>
  <script type="application/ld+json"><?= $schema_json ?></script>
  <?php endif; ?>
</head>
<body class="<?= e($body_class) ?>">
  <a class="skip-link" href="#main-content">Skip to main content</a>
  <?php require __DIR__ . '/navbar.php'; ?>
