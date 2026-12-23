<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$user = require_login();
$updates = db()->query('SELECT * FROM updates ORDER BY update_date DESC, update_time DESC, id DESC')->fetchAll();
$photoStmt = db()->prepare('SELECT * FROM update_photos WHERE update_id = ? ORDER BY sort_order ASC, id ASC');

$pageTitle = 'Updates';
$pageClass = 'page-feed';
require __DIR__ . '/includes/header.php';
?>
<section class="section-head">
  <h1>Updates</h1>
  <p>Fresh drops from the kitchen. Tap Order Now to send your details on WhatsApp.</p>
</section>

<?php if (!$updates): ?>
  <div class="empty">No updates have been posted yet. Follow Instagram or check back soon.</div>
<?php else: ?>
  <section class="ig-feed">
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
