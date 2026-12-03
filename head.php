<?php
/**
 * Shared document head. A page sets these vars before including this file:
 *   $page_title       — browser/tab + OG title
 *   $page_description — meta + OG description
 *   $page_slug        — marks the active nav link (home|about|services|cybersecurity|industries|contact)
 */
$page_title       = $page_title       ?? 'Navaacharan — R&D, Software & Cybersecurity Solutions';
$page_description = $page_description ?? 'AI/ML, software, embedded systems, applied R&D and cybersecurity services — VAPT, audits and compliance — for industry, enterprise and government.';
$page_slug        = $page_slug        ?? '';
// Base URL path, derived from where the site is served so it works both
// under a subfolder (XAMPP: /Navaacharan) and at the web root (production: /).
$base             = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
// Cache-busting versions — auto-update whenever the asset file changes,
// so browsers never serve a stale CSS/JS from a previous deploy.
$css_ver          = @filemtime(__DIR__ . '/css/main.css') ?: '1';
$js_ver           = @filemtime(__DIR__ . '/js/main.js')  ?: '1';
$icon_ver         = @filemtime(__DIR__ . '/images/favicon-package/favicon.svg') ?: '1';
$logo_ver         = @filemtime(__DIR__ . '/images/logo.png') ?: '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <script>document.documentElement.classList.add('js');</script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
  <meta name="author" content="Navaacharan">
  <meta name="robots" content="index, follow">
  <meta name="theme-color" content="#16130F">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Navaacharan">
  <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
  <meta property="og:image" content="<?= $base ?>/images/og.png">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Favicon -->
  <link rel="icon" href="<?= $base ?>/images/favicon-package/favicon.ico?v=<?= $icon_ver ?>" sizes="any">
  <link rel="icon" type="image/svg+xml" href="<?= $base ?>/images/favicon-package/favicon.svg?v=<?= $icon_ver ?>">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= $base ?>/images/favicon-package/favicon-32.png?v=<?= $icon_ver ?>">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= $base ?>/images/favicon-package/favicon-16.png?v=<?= $icon_ver ?>">
  <link rel="apple-touch-icon" href="<?= $base ?>/images/favicon-package/apple-touch-icon.png?v=<?= $icon_ver ?>">

  <!-- Font: Inter only (variable: weight, italic, optical size) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300..700;1,14..32,300..700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= $base ?>/css/main.css?v=<?= $css_ver ?>">
</head>
<body>
