<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'About';
require __DIR__ . '/includes/header.php';
?>
<section class="section-head">
  <h1>About <?= e(SITE_NAME) ?></h1>
  <p><?= e(SITE_TAGLINE) ?></p>
</section>

<article class="panel wide about-card">
  <img class="auth-logo" src="<?= e(logo_url()) ?>" alt="<?= e(SITE_NAME) ?> logo">
  <p class="lead"><?= e(ABOUT_INTRO) ?></p>
  <p><?= e(ABOUT_STORY) ?></p>
  <ul class="about-facts">
    <li><strong>Baker:</strong> <?= e(FOUNDER_NAME) ?></li>
    <li><strong>Location:</strong> <?= e(OWNER_LOCATION) ?></li>
    <li><strong>WhatsApp:</strong> <?= e(format_display_phone(OWNER_WHATSAPP)) ?></li>
    <li><strong>Phone:</strong> <?= e(format_display_phone(OWNER_PHONE_PRIMARY)) ?><?php if (OWNER_PHONE_SECONDARY !== ''): ?> · <?= e(format_display_phone(OWNER_PHONE_SECONDARY)) ?><?php endif; ?></li>
    <li><strong>Service:</strong> <?= e(SERVICE_NOTE) ?></li>
  </ul>
  <div class="hero-actions">
    <a class="btn btn-primary" href="<?= e(wa_link(OWNER_WHATSAPP, order_whatsapp_intro())) ?>" target="_blank" rel="noopener">Order on WhatsApp</a>
    <a class="btn btn-ghost" href="<?= e(base_url('updates.php')) ?>">See today’s bakes</a>
    <a class="btn btn-ghost" href="<?= e(base_url('contact.php')) ?>">Contact</a>
  </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
