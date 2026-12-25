<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? SITE_NAME;
$pageClass = $pageClass ?? '';
$user = db_available() ? current_user() : null;
$flash = take_flash();
$nav = [
    'index.php' => 'Home',
    'gallery.php' => 'Gallery',
    'updates.php' => 'Updates',
    'reviews.php' => 'Reviews',
    'contact.php' => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="description" content="<?= e(defined('SITE_DESCRIPTION') ? SITE_DESCRIPTION : SITE_TAGLINE) ?>">
  <meta name="theme-color" content="#ffffff">
  <title><?= e($pageTitle) ?> · <?= e(SITE_NAME) ?></title>
  <link rel="icon" href="<?= e(logo_url()) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
</head>
<body class="site-body <?= e($pageClass) ?>">
  <header class="site-header">
    <a class="site-brand" href="<?= e(base_url('index.php')) ?>">
      <img src="<?= e(logo_url()) ?>" alt="<?= e(SITE_NAME) ?>">
      <span>
        <strong><?= e(SITE_NAME) ?></strong>
        <small>Home bakery · <?= e(OWNER_LOCATION) ?></small>
      </span>
    </a>
    <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="site-navigation">
      <span class="cake-menu" aria-hidden="true">
        <span class="cake-candle"></span>
        <span class="cake-flame"></span>
        <span class="cake-tier cake-tier-top"></span>
        <span class="cake-tier cake-tier-middle"></span>
        <span class="cake-tier cake-tier-bottom"></span>
        <span class="cake-plate"></span>
      </span>
    </button>
    <nav class="site-nav" id="site-navigation" aria-label="Primary">
      <?php foreach ($nav as $file => $label): ?>
        <a class="<?= current_page() === $file ? 'active' : '' ?>" href="<?= e(base_url($file)) ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
      <a class="mobile-account-link" href="<?= e(base_url($user ? 'logout.php' : 'login.php')) ?>">
        <?= $user ? 'Log out' : 'Log in' ?>
      </a>
    </nav>
    <div class="site-header-actions">
      <?php if ($user): ?>
        <a href="<?= e(base_url('logout.php')) ?>">Log out</a>
      <?php else: ?>
        <a class="<?= current_page() === 'login.php' ? 'active' : '' ?>" href="<?= e(base_url('login.php')) ?>">Log in</a>
      <?php endif; ?>
    </div>
  </header>

  <main class="site-main">
    <?php if ($flash): ?>
      <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
    <?php if (!db_available()): ?>
      <div class="flash flash-error">
        The <?= e(DB_NAME) ?> database is not connected yet.
        <a href="<?= e(base_url('install.php')) ?>">Run setup</a>
      </div>
    <?php endif; ?>
