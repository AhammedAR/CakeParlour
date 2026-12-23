<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$user = current_user();
$errors = [];
$comment = trim((string) ($_POST['comment'] ?? ''));
$ratingValue = (int) ($_POST['rating'] ?? 5);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!$user) {
        flash('info', 'Log in or create an account to post a review.');
        redirect('login.php?next=reviews.php');
    }
    if ($ratingValue < 1 || $ratingValue > 5) {
        $errors[] = 'Please choose a rating from 1 to 5.';
    }
    if (strlen($comment) < 8) {
        $errors[] = REVIEW_COMMENT_ERROR;
    }
    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO reviews (user_id, rating, comment) VALUES (?, ?, ?)');
        $stmt->execute([(int) $user['id'], $ratingValue, $comment]);
        flash('success', 'Thank you for reviewing ' . SITE_NAME . '.');
        redirect('reviews.php');
    }
}

$rating = average_rating();
$reviews = db()->query('SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.user_id ORDER BY r.id DESC')->fetchAll();

$pageTitle = 'Reviews';
require __DIR__ . '/includes/header.php';
?>
<section class="section-head">
  <h1>Reviews</h1>
  <p><?= e((string) $rating['avg']) ?> average from <?= (int) $rating['total'] ?> review<?= (int) $rating['total'] === 1 ? '' : 's' ?>. Anyone can read them. Sign in to post yours.</p>
</section>

<?php if ($user): ?>
  <form class="panel wide" method="post">
    <h2>Add a comment</h2>
    <?php foreach ($errors as $error): ?>
      <div class="flash flash-error"><?= e($error) ?></div>
    <?php endforeach; ?>
    <?= csrf_field() ?>
    <label for="rating">Rating</label>
    <select id="rating" name="rating">
      <?php for ($i = 5; $i >= 1; $i--): ?>
        <option value="<?= $i ?>" <?= $ratingValue === $i ? 'selected' : '' ?>><?= $i ?> star<?= $i === 1 ? '' : 's' ?></option>
      <?php endfor; ?>
    </select>
    <label for="comment">Your review</label>
    <textarea id="comment" name="comment" placeholder="<?= e(REVIEW_PLACEHOLDER) ?>" required><?= e($comment) ?></textarea>
    <div class="hero-actions">
      <button class="btn btn-primary btn-block" type="submit">Post review</button>
    </div>
  </form>
<?php else: ?>
  <div class="panel wide">
    <h2>Leave a review</h2>
    <p class="lead">Anyone can read customer reviews. Log in or create an account to post one.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="<?= e(base_url('login.php?next=reviews.php')) ?>">Log in</a>
      <a class="btn btn-ghost" href="<?= e(base_url('register.php')) ?>">Create account</a>
    </div>
  </div>
<?php endif; ?>

<section class="section">
  <?php if (!$reviews): ?>
    <div class="empty"><?= e(REVIEW_EMPTY) ?></div>
  <?php else: ?>
    <div class="review-list">
      <?php foreach ($reviews as $review): ?>
        <article class="review-card">
          <span class="mini-avatar"><span><?= e(initials($review['name'])) ?></span></span>
          <div>
            <h3><?= e($review['name']) ?></h3>
            <?= stars_html((int) $review['rating']) ?>
            <p><?= nl2br(e($review['comment'])) ?></p>
            <p class="muted"><?= e(date('d M Y', strtotime($review['created_at']))) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
