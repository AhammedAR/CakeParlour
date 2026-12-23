<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? SITE_NAME;
$pageClass = $pageClass ?? '';
$user = db_available() ? current_user() : null;
$flash = take_flash();
$nav = [
    'index.php' => ['label' => 'Home', 'icon' => 'home'],
    'gallery.php' => ['label' => 'Gallery', 'icon' => 'grid'],
    'updates.php' => ['label' => 'Updates', 'icon' => 'plus'],
    'reviews.php' => ['label' => 'Reviews', 'icon' => 'heart'],
    'contact.php' => ['label' => 'Contact', 'icon' => 'chat'],
];

function nav_icon(string $name): string
{
    $icons = [
        'home' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1z"/></svg>',
        'grid' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zm9 0h7v7h-7zM4 13h7v7H4zm9 0h7v7h-7z"/></svg>',
        'plus' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 5h2v6h6v2h-6v6h-2v-6H5v-2h6z"/></svg>',
        'heart' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-9.2-8.2C1 9.2 2.4 6 5.6 6c1.8 0 3.2 1 3.4 2.4C9.2 7 10.6 6 12.4 6 15.6 6 17 9.2 15.2 11.8 13 15.6 12 20 12 20z"/></svg>',
        'chat' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H8l-4 4z"/></svg>',
        'user' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-4 0-7 2-7 4.5V20h14v-1.5C19 16 16 14 12 14z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.5 3h9A4.5 4.5 0 0 1 21 7.5v9A4.5 4.5 0 0 1 16.5 21h-9A4.5 4.5 0 0 1 3 16.5v-9A4.5 4.5 0 0 1 7.5 3zm0 1.8A2.7 2.7 0 0 0 4.8 7.5v9A2.7 2.7 0 0 0 7.5 19.2h9a2.7 2.7 0 0 0 2.7-2.7v-9A2.7 2.7 0 0 0 16.5 4.8h-9zM12 8.1A3.9 3.9 0 1 1 8.1 12 3.9 3.9 0 0 1 12 8.1zm0 1.8A2.1 2.1 0 1 0 14.1 12 2.1 2.1 0 0 0 12 9.9zm4.65-3.15a1.05 1.05 0 1 1-1.05 1.05 1.05 1.05 0 0 1 1.05-1.05z"/></svg>',
    ];
    return $icons[$name] ?? $icons['home'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#ffffff">
  <title><?= e($pageTitle) ?> · <?= e(SITE_NAME) ?></title>
  <link rel="icon" href="<?= e(logo_url()) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
</head>
<body class="ig-body <?= e($pageClass) ?>">
  <aside class="ig-sidebar">
    <a class="ig-side-brand" href="<?= e(base_url('index.php')) ?>">
      <img src="<?= e(logo_url()) ?>" alt="<?= e(SITE_NAME) ?>">
      <span><?= e(SITE_NAME) ?></span>
    </a>
    <nav class="ig-side-nav">
      <?php foreach ($nav as $file => $item): ?>
        <a class="<?= current_page() === $file ? 'active' : '' ?>" href="<?= e(base_url($file)) ?>">
          <?= nav_icon($item['icon']) ?>
          <span><?= e($item['label']) ?></span>
        </a>
      <?php endforeach; ?>
      <?php if ($user): ?>
        <a href="<?= e(base_url('logout.php')) ?>">
          <?= nav_icon('user') ?>
          <span>Log out</span>
        </a>
      <?php else: ?>
        <a class="<?= current_page() === 'login.php' ? 'active' : '' ?>" href="<?= e(base_url('login.php')) ?>">
          <?= nav_icon('user') ?>
          <span>Log in</span>
        </a>
      <?php endif; ?>
    </nav>
    <a class="ig-side-ig" href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer"><?= e(instagram_tag()) ?></a>
  </aside>

  <div class="ig-app">
    <header class="ig-topbar">
      <a class="ig-top-brand" href="<?= e(base_url('index.php')) ?>">
        <img src="<?= e(logo_url()) ?>" alt="">
        <strong><?= e(SITE_NAME) ?></strong>
      </a>
      <div class="ig-top-actions">
        <a class="ig-top-instagram" href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(INSTAGRAM_LINK_LABEL) ?>"><?= nav_icon('instagram') ?></a>
        <?php if ($user): ?>
          <a href="<?= e(base_url('logout.php')) ?>">Log out</a>
        <?php else: ?>
          <a href="<?= e(base_url('login.php')) ?>">Log in</a>
        <?php endif; ?>
      </div>
    </header>

    <main class="ig-main">
      <?php if ($flash): ?>
        <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
      <?php endif; ?>
      <?php if (!db_available()): ?>
        <div class="flash flash-error">
          The <?= e(DB_NAME) ?> database is not connected yet.
          <a href="<?= e(base_url('install.php')) ?>">Run setup</a>
        </div>
      <?php endif; ?>
