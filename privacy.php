<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Privacy';
require __DIR__ . '/includes/header.php';
?>
<section class="section-head">
  <h1>Privacy</h1>
  <p>How <?= e(SITE_NAME) ?> uses customer details</p>
</section>

<article class="panel wide about-card">
  <p><?= e(SITE_NAME) ?> is a home bakery in <?= e(OWNER_LOCATION) ?>. This website is used to show cakes, take orders, collect reviews, and receive messages.</p>
  <h2>What we collect</h2>
  <p>A customer account stores a name, WhatsApp number, and a password created for this bakery website. Orders, gallery photos, reviews, and contact messages are saved so the baker can reply and prepare cakes.</p>
  <h2>How details are used</h2>
  <p>The baker uses these details to confirm orders, arrange delivery or pickup, and reply on WhatsApp or phone. Customer lists stay in the bakery admin panel.</p>
  <h2>What this website does not ask for</h2>
  <p>This bakery website asks only for Cake Parlour account details. Payment card numbers and social media passwords are not collected here.</p>
  <h2>Contact</h2>
  <p>Questions about an order or stored details can be sent on WhatsApp at <?= e(format_display_phone(OWNER_WHATSAPP)) ?> or through the <a href="<?= e(base_url('contact.php')) ?>">contact page</a>.</p>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
