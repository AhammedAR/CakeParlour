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
        flash('success', 'You are logged in to your Cake Parlour account.');
        redirect($next);
    }
}

$pageTitle = 'Customer account';
$pageRobots = 'noindex,follow';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-shell">
  <form class="auth-card" method="post" autocomplete="on">
    <img class="auth-logo" src="<?= e(logo_url()) ?>" alt="<?= e(SITE_NAME) ?>">
    <p class="eyebrow">Bakery customer account</p>
    <h1><?= e(SITE_NAME) ?></h1>
    <p class="lead">Log in with the WhatsApp number and password created for this bakery website.</p>
    <p class="account-notice"><?= e(ACCOUNT_NOTICE) ?></p>
    <?php foreach ($errors as $error): ?>
      <div class="flash flash-error"><?= e($error) ?></div>
    <?php endforeach; ?>
    <?= csrf_field() ?>
    <input type="hidden" name="next" value="<?= e($next) ?>">
    <label for="whatsapp">WhatsApp number</label>
    <input id="whatsapp" name="whatsapp" value="<?= e($whatsapp) ?>" placeholder="0771234567" inputmode="tel" autocomplete="tel" required>
    <label for="password">Cake Parlour password</label>
    <input id="password" type="password" name="password" autocomplete="current-password" required>
    <div class="hero-actions">
      <button class="btn btn-primary" type="submit">Log in</button>
      <a class="btn btn-ghost" href="<?= e(base_url('register.php')) ?>">Create an account</a>
    </div>
    <p class="auth-help"><a href="<?= e(base_url('privacy.php')) ?>">How customer details are used</a></p>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
