<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$user = current_user();
$errors = [];
$caption = trim((string) ($_POST['caption'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!$user) {
        flash('info', GALLERY_LOGIN_FLASH);
        redirect('login.php?next=gallery.php');
    }
    try {
        $filename = save_uploaded_image($_FILES['photo'] ?? [], UPLOAD_GALLERY);
        $stmt = db()->prepare('INSERT INTO gallery_photos (user_id, image_path, caption, status) VALUES (?, ?, ?, ?)');
        $stmt->execute([(int) $user['id'], 'uploads/gallery/' . $filename, $caption !== '' ? $caption : null, 'pending']);
        flash('success', GALLERY_UPLOAD_SUCCESS);
        redirect('gallery.php');
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}

$photos = db()->query("SELECT g.*, u.name FROM gallery_photos g JOIN users u ON u.id = g.user_id WHERE g.status = 'kept' ORDER BY g.id DESC")->fetchAll();
$myPhotos = [];
if ($user) {
    $mine = db()->prepare('SELECT * FROM gallery_photos WHERE user_id = ? ORDER BY id DESC');
    $mine->execute([(int) $user['id']]);
    $myPhotos = $mine->fetchAll();
}

$momentOpen = $errors !== [];
$pageTitle = GALLERY_TITLE;
$pageClass = 'page-gallery';
require __DIR__ . '/includes/header.php';
?>
<section class="section-head">
  <h1><?= e(GALLERY_TITLE) ?></h1>
  <p>Customer cake photos</p>
</section>

<div class="moment-share">
  <div class="moment-toggle">
    <span class="moment-toggle-copy">
      <button class="moment-expand" type="button" data-expand-panel="moment-panel" aria-expanded="<?= $momentOpen ? 'true' : 'false' ?>" aria-controls="moment-panel">
        <?= e(GALLERY_MOMENT_BUTTON) ?>
      </button>
      <a class="moment-ig" href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer"><?= e(instagram_tag()) ?></a>
    </span>
    <button class="moment-expand-icon" type="button" data-expand-panel="moment-panel" aria-expanded="<?= $momentOpen ? 'true' : 'false' ?>" aria-controls="moment-panel" aria-label="<?= e(GALLERY_MOMENT_BUTTON) ?>">
      <span class="moment-toggle-icon" aria-hidden="true"><?= $momentOpen ? '−' : '+' ?></span>
    </button>
  </div>

  <div class="moment-panel" id="moment-panel" <?= $momentOpen ? '' : 'hidden' ?>>
    <?php if ($user): ?>
      <form class="panel wide" method="post" enctype="multipart/form-data">
        <h2><?= e(GALLERY_FORM_TITLE) ?></h2>
        <?php foreach ($errors as $error): ?>
          <div class="flash flash-error"><?= e($error) ?></div>
        <?php endforeach; ?>
        <?= csrf_field() ?>
        <label for="photo">Photo</label>
        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
        <label for="caption">Caption</label>
        <input id="caption" name="caption" value="<?= e($caption) ?>" placeholder="<?= e(GALLERY_CAPTION_PLACEHOLDER) ?>">
        <div class="hero-actions">
          <button class="btn btn-primary btn-block" type="submit">Share photo</button>
        </div>
      </form>
    <?php else: ?>
      <div class="panel wide">
        <h2><?= e(GALLERY_SHARE_TITLE) ?></h2>
        <p class="lead">Log in to share a photo.</p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="<?= e(base_url('login.php?next=gallery.php')) ?>">Log in</a>
          <a class="btn btn-ghost" href="<?= e(base_url('register.php')) ?>">Create account</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="section-head"><h2>Customer cakes</h2></div>
<?php if (!$photos): ?>
  <div class="empty"><?= e(GALLERY_EMPTY) ?></div>
<?php else: ?>
  <div class="gallery-grid">
    <?php foreach ($photos as $photo): ?>
      <figure class="gallery-item">
        <a href="<?= e(base_url($photo['image_path'])) ?>" data-lightbox data-caption="<?= e($photo['caption'] ?: $photo['name']) ?>">
          <img src="<?= e(base_url($photo['image_path'])) ?>" alt="<?= e($photo['caption'] ?: GALLERY_PHOTO_ALT) ?>" loading="lazy" decoding="async">
        </a>
        <figcaption><?= e($photo['caption'] ?: $photo['name']) ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($myPhotos): ?>
  <div class="section-head"><h2>Your photos</h2></div>
  <div class="gallery-grid">
    <?php foreach ($myPhotos as $photo): ?>
      <figure class="gallery-item">
        <img src="<?= e(base_url($photo['image_path'])) ?>" alt="<?= e(GALLERY_OWN_PHOTO_ALT) ?>">
        <figcaption><?= e($photo['status'] === 'kept' ? 'Kept' : 'Waiting') ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="lightbox" id="lightbox" hidden>
  <div>
    <img alt="Gallery photo">
    <p></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
