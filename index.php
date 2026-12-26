<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Home';
$pageClass = 'page-home';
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
<section class="hero">
  <img class="hero-logo" src="<?= e(logo_url()) ?>" alt="<?= e(SITE_NAME) ?> logo">
  <p class="eyebrow">Home bakery · <?= e(OWNER_LOCATION) ?></p>
  <h1><?= e(SITE_NAME) ?></h1>
  <p class="hero-tagline"><?= e(SITE_TAGLINE) ?></p>
  <p class="hero-bio">Founder <?= e(FOUNDER_NAME) ?>. Fresh cakes for delivery and pickup in Akurana.</p>
  <?php if ((int) $rating['total'] > 0): ?>
    <p class="hero-rating"><?= e((string) $rating['avg']) ?> average from <?= (int) $rating['total'] ?> customer review<?= (int) $rating['total'] === 1 ? '' : 's' ?></p>
  <?php endif; ?>
  <div class="hero-actions">
    <a class="btn btn-primary" href="<?= e(wa_link(OWNER_WHATSAPP, order_whatsapp_intro())) ?>" target="_blank" rel="noopener">Order on WhatsApp</a>
    <a class="btn btn-ghost" href="<?= e(base_url('updates.php')) ?>">See today’s bakes</a>
    <a class="btn btn-ghost" href="<?= e(base_url('gallery.php')) ?>">View gallery</a>
  </div>
</section>

<section class="quick-links" aria-label="Bakery pages">
  <a class="quick-card" href="<?= e(base_url('updates.php')) ?>">
    <strong>Today’s bakes</strong>
    <span>Fresh cakes and prices</span>
  </a>
  <a class="quick-card" href="<?= e(base_url('gallery.php')) ?>">
    <strong>Gallery</strong>
    <span>Customer cakes</span>
  </a>
  <a class="quick-card" href="<?= e(base_url('reviews.php')) ?>">
    <strong>Reviews</strong>
    <span>Customer feedback</span>
  </a>
  <a class="quick-card" href="<?= e(base_url('about.php')) ?>">
    <strong>About</strong>
    <span>Baker and location</span>
  </a>
</section>

<?php if ($latestUpdates): ?>
  <section class="section">
    <div class="section-head">
      <h2>Latest bakes</h2>
      <p>Available cakes from the bakery</p>
    </div>
    <div class="bake-list">
      <?php foreach ($latestUpdates as $item): ?>
        <?php
          $photoStmt->execute([(int) $item['id']]);
          $photos = $photoStmt->fetchAll();
          require __DIR__ . '/includes/update_post.php';
        ?>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

<section class="section">
  <div class="section-head">
    <h2>Customer gallery</h2>
    <p>Recent customer cakes</p>
  </div>
  <?php if (!$keptPhotos): ?>
    <div class="empty"><?= e(GALLERY_HOME_EMPTY) ?></div>
  <?php else: ?>
    <div class="gallery-grid">
      <?php foreach ($keptPhotos as $photo): ?>
        <figure class="gallery-item">
          <a href="<?= e(base_url($photo['image_path'])) ?>" data-lightbox data-caption="<?= e($photo['caption'] ?: $photo['name']) ?>">
            <img src="<?= e(base_url($photo['image_path'])) ?>" alt="<?= e($photo['caption'] ?: GALLERY_PHOTO_ALT) ?>" loading="lazy" decoding="async">
          </a>
          <figcaption><?= e($photo['caption'] ?: $photo['name']) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<section class="section about-home">
  <div class="section-head">
    <h2>Visit the bakery</h2>
    <p><?= e(ABOUT_INTRO) ?></p>
  </div>
  <div class="hero-actions">
    <a class="btn btn-primary" href="<?= e(base_url('about.php')) ?>">About <?= e(SITE_NAME) ?></a>
    <a class="btn btn-ghost" href="<?= e(base_url('contact.php')) ?>">Contact the baker</a>
  </div>
</section>

<div class="lightbox" id="lightbox" hidden>
  <div>
    <img alt="Gallery photo">
    <p></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
