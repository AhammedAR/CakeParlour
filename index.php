<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Home';
$pageClass = 'page-home';
$counts = site_counts();
$rating = ['total' => 0, 'avg' => 0];
$latestUpdates = [];
$keptPhotos = [];
$photoStmt = null;

if (db_available()) {
    $rating = average_rating();
    $latestUpdates = db()->query('SELECT * FROM updates ORDER BY update_date DESC, update_time DESC, id DESC LIMIT 3')->fetchAll();
    $keptPhotos = db()->query("SELECT g.*, u.name FROM gallery_photos g JOIN users u ON u.id = g.user_id WHERE g.status = 'kept' ORDER BY g.id DESC LIMIT 12")->fetchAll();
    $photoStmt = db()->prepare('SELECT * FROM update_photos WHERE update_id = ? ORDER BY sort_order ASC, id ASC');
}

require __DIR__ . '/includes/header.php';
?>
<section class="ig-profile">
  <div class="ig-profile-top">
    <div class="ig-avatar">
      <img src="<?= e(logo_url()) ?>" alt="<?= e(SITE_NAME) ?> logo">
    </div>
    <div>
      <p class="ig-username"><?= e(SITE_HANDLE) ?></p>
      <div class="ig-stats">
        <span><strong><?= (int) $counts['posts'] ?></strong> posts</span>
        <span><strong><?= (int) $counts['reviews'] ?></strong> reviews</span>
        <span><strong><?= e((string) $rating['avg']) ?></strong> rating</span>
      </div>
    </div>
  </div>
  <div class="ig-bio">
    <h1><?= e(SITE_NAME) ?></h1>
    <?php foreach (site_bio_lines() as $line): ?>
      <p><?= e($line) ?></p>
    <?php endforeach; ?>
    <p class="muted">📍 <?= e(OWNER_LOCATION) ?></p>
  </div>
  <div class="ig-actions">
    <a class="btn btn-primary" href="<?= e(base_url('updates.php')) ?>">See updates</a>
    <a class="btn btn-ghost" href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener">Follow</a>
  </div>
</section>

<section class="stories" aria-label="Highlights">
  <a class="story" href="<?= e(base_url('updates.php')) ?>">
    <span class="story-ring"><span>🍰</span></span>
    Updates
  </a>
  <a class="story" href="<?= e(base_url('gallery.php')) ?>">
    <span class="story-ring"><span>📷</span></span>
    Gallery
  </a>
  <a class="story" href="<?= e(base_url('reviews.php')) ?>">
    <span class="story-ring"><span>★</span></span>
    Reviews
  </a>
  <a class="story" href="<?= e(base_url('contact.php')) ?>">
    <span class="story-ring"><span>💬</span></span>
    Contact
  </a>
  <a class="story" href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener">
    <span class="story-ring"><img src="<?= e(logo_url()) ?>" alt=""></span>
    Instagram
  </a>
</section>

<?php if ($latestUpdates): ?>
  <section class="ig-feed">
    <?php foreach ($latestUpdates as $item): ?>
      <?php
        $photoStmt->execute([(int) $item['id']]);
        $photos = $photoStmt->fetchAll();
        require __DIR__ . '/includes/update_post.php';
      ?>
    <?php endforeach; ?>
  </section>
<?php endif; ?>

<div class="ig-grid-head"><span>Gallery</span></div>
<?php if (!$keptPhotos): ?>
  <div class="empty"><?= e(GALLERY_HOME_EMPTY) ?></div>
<?php else: ?>
  <div class="gallery-grid">
    <?php foreach ($keptPhotos as $photo): ?>
      <figure class="gallery-item">
        <img src="<?= e(base_url($photo['image_path'])) ?>" alt="<?= e($photo['caption'] ?: GALLERY_PHOTO_ALT) ?>">
        <figcaption><?= e($photo['caption'] ?: $photo['name']) ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
