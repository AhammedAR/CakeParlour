<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$errors = [];
$name = trim((string) ($_POST['name'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }
    if (!is_valid_lk_phone($phone)) {
        $errors[] = 'Please enter a valid phone number.';
    }
    if (strlen($message) < 8) {
        $errors[] = 'Please write a short message.';
    }
    if (!$errors && db_available()) {
        $stmt = db()->prepare('INSERT INTO contact_messages (name, phone, message) VALUES (?, ?, ?)');
        $stmt->execute([$name, normalize_lk_phone($phone), $message]);
        flash('success', CONTACT_SENT_FLASH);
        redirect('contact.php');
    }
}

$pageTitle = 'Contact us';
require __DIR__ . '/includes/header.php';
?>
<section class="section-head">
  <h1>Contact</h1>
  <p>Orders and enquiries</p>
</section>

<div class="contact-list">
  <article class="card">
    <h3>WhatsApp orders</h3>
    <p><?= e(format_intl_phone(OWNER_WHATSAPP)) ?></p>
    <a class="btn btn-primary" href="<?= e(wa_link(OWNER_WHATSAPP, order_whatsapp_intro())) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
  </article>
  <article class="card">
    <h3><?= e(CONTACT_CALL_HEADING) ?></h3>
    <?php if (OWNER_PHONE_PRIMARY !== ''): ?>
      <p><?= e(format_display_phone(OWNER_PHONE_PRIMARY)) ?></p>
    <?php endif; ?>
    <?php if (OWNER_PHONE_SECONDARY !== ''): ?>
      <p><?= e(format_display_phone(OWNER_PHONE_SECONDARY)) ?></p>
    <?php endif; ?>
  </article>
  <article class="card">
    <h3>Find us</h3>
    <p><?= e(OWNER_LOCATION) ?></p>
    <p><?= e(SERVICE_NOTE) ?></p>
    <p>Founder: <?= e(FOUNDER_NAME) ?></p>
    <a href="<?= e(base_url('about.php')) ?>">About the bakery</a>
  </article>
</div>

<section class="section">
  <form class="panel wide" method="post">
    <h2>Send a message</h2>
    <?php foreach ($errors as $error): ?>
      <div class="flash flash-error"><?= e($error) ?></div>
    <?php endforeach; ?>
    <?= csrf_field() ?>
    <label for="name">Name</label>
    <input id="name" name="name" value="<?= e($name) ?>" required>
    <label for="phone">Phone</label>
    <input id="phone" name="phone" value="<?= e($phone) ?>" required>
    <label for="message">Message</label>
    <textarea id="message" name="message" required><?= e($message) ?></textarea>
    <div class="hero-actions">
      <button class="btn btn-primary btn-block" type="submit">Send message</button>
    </div>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
