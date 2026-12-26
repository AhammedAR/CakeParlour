<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    redirect('index.php');
}

$errors = [];
$name = trim((string) ($_POST['name'] ?? ''));
$whatsapp = trim((string) ($_POST['whatsapp'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if ($name === '' || strlen($name) < 2) {
        $errors[] = 'Please enter your name.';
    }
    if (!is_valid_lk_phone($whatsapp)) {
        $errors[] = 'Please enter a valid WhatsApp number, for example 0771234567.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    $normalized = normalize_lk_phone($whatsapp);
    if (!$errors) {
        $check = db()->prepare('SELECT id FROM users WHERE whatsapp = ?');
        $check->execute([$normalized]);
        if ($check->fetch()) {
            $errors[] = 'That WhatsApp number already has an account. Please log in.';
        }
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO users (name, whatsapp, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $normalized, password_hash($password, PASSWORD_DEFAULT)]);
        $user = ['id' => (int) db()->lastInsertId()];
        login_user($user);
        flash('success', 'Welcome to ' . SITE_NAME . '. Your bakery account is ready.');
        redirect('updates.php');
    }
}

$pageTitle = 'Create account';
$pageRobots = 'noindex,follow';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-shell">
  <form class="auth-card" method="post" autocomplete="on">
    <img class="auth-logo" src="<?= e(logo_url()) ?>" alt="<?= e(SITE_NAME) ?>">
    <p class="eyebrow">Bakery customer account</p>
    <h1>Create your account</h1>
    <p class="lead">Create a Cake Parlour account to order cakes, share a photo, or leave a review.</p>
    <p class="account-notice"><?= e(ACCOUNT_NOTICE) ?></p>
    <?php foreach ($errors as $error): ?>
      <div class="flash flash-error"><?= e($error) ?></div>
    <?php endforeach; ?>
    <?= csrf_field() ?>
    <label for="name">Name</label>
    <input id="name" name="name" value="<?= e($name) ?>" autocomplete="name" required>
    <label for="whatsapp">WhatsApp number</label>
    <input id="whatsapp" name="whatsapp" value="<?= e($whatsapp) ?>" placeholder="0771234567" inputmode="tel" autocomplete="tel" required>
    <label for="password">Cake Parlour password</label>
    <input id="password" type="password" name="password" autocomplete="new-password" required>
    <label for="confirm_password">Confirm password</label>
    <input id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" required>
    <div class="hero-actions">
      <button class="btn btn-primary" type="submit">Create account</button>
      <a class="btn btn-ghost" href="<?= e(base_url('login.php')) ?>">I already have an account</a>
    </div>
    <p class="auth-help"><a href="<?= e(base_url('privacy.php')) ?>">How customer details are used</a></p>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
