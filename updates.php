<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$user = current_user();
$updates = [];
$photoStmt = null;

if (db_available()) {
    $updates = db()->query('SELECT * FROM updates ORDER BY update_date DESC, update_time DESC, id DESC')->fetchAll();
    $photoStmt = db()->prepare('SELECT * FROM update_photos WHERE update_id = ? ORDER BY sort_order ASC, id ASC');
}

$pageTitle = 'Today’s bakes';
$pageClass = 'page-updates';
require __DIR__ . '/includes/header.php';
?>
<?php if (isset($_GET['caught']) && $_GET['caught'] === '1'): ?>
  <div class="flash flash-success caught-message" role="status">Congratulations! You caught the cake.</div>
<?php endif; ?>
<section class="section-head">
  <h1>Today’s bakes</h1>
  <p>Fresh cakes available now from <?= e(SITE_NAME) ?></p>
</section>

<?php if (!$updates): ?>
  <div class="empty">No new cakes are listed yet. Message the baker on WhatsApp to ask what is available.</div>
<?php else: ?>
  <section class="bake-list">
    <?php foreach ($updates as $item): ?>
      <?php
        $photoStmt->execute([(int) $item['id']]);
        $photos = $photoStmt->fetchAll();
        require __DIR__ . '/includes/update_post.php';
      ?>
    <?php endforeach; ?>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
