<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    redirect('index.php');
}

$errors = [];
$whatsapp = trim((string) ($_POST['whatsapp'] ?? ''));
$next = safe_next_page($_GET['next'] ?? $_POST['next'] ?? 'index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $password = (string) ($_POST['password'] ?? '');
    $normalized = normalize_lk_phone($whatsapp);

    $stmt = db()->prepare('SELECT * FROM users WHERE whatsapp = ?');
    $stmt->execute([$normalized]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $errors[] = 'WhatsApp number or password is incorrect.';
    } else {
        login_user($user);
        flash('success', 'You are logged in.');
        redirect($next);
    }
}

$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-shell">
  <form class="auth-card" method="post">
    <img class="auth-logo" src="<?= e(logo_url()) ?>" alt="<?= e(SITE_NAME) ?>">
    <h1><?= e(SITE_NAME) ?></h1>
    <p class="lead">Log in to post a review, share a gallery photo, or open Updates.</p>
    <?php foreach ($errors as $error): ?>
      <div class="flash flash-error"><?= e($error) ?></div>
    <?php endforeach; ?>
    <?= csrf_field() ?>
    <input type="hidden" name="next" value="<?= e($next) ?>">
    <label for="whatsapp">WhatsApp number</label>
    <input id="whatsapp" name="whatsapp" value="<?= e($whatsapp) ?>" placeholder="0771234567" required>
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    <div class="hero-actions">
      <button class="btn btn-primary" type="submit">Log in</button>
      <a class="btn btn-ghost" href="<?= e(base_url('register.php')) ?>">Create an account</a>
    </div>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
