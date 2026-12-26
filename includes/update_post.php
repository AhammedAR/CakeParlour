<?php
declare(strict_types=1);

/** @var array $item */
/** @var array $photos */
/** @var array|null $user */
$when = date('d M Y', strtotime($item['update_date'])) . ' · ' . date('g:i A', strtotime($item['update_time']));
$photoCount = count($photos);
$orderName = !empty($user['name']) ? (string) $user['name'] : '';
$orderPhone = !empty($user['whatsapp']) ? format_display_phone((string) $user['whatsapp']) : '';
?>
<article class="bake-card">
  <header class="bake-card-head">
    <div>
      <p class="eyebrow"><?= e(SITE_NAME) ?></p>
      <h3><?= e($item['product_name']) ?></h3>
      <small><?= e($when) ?></small>
    </div>
    <span class="price"><?= e(money_lkr($item['price'])) ?></span>
  </header>

  <?php if ($photos): ?>
    <div class="bake-media" <?= $photoCount > 1 ? 'data-carousel' : '' ?>>
      <?php foreach ($photos as $index => $photo): ?>
        <div class="bake-slide" <?= $index > 0 ? 'hidden' : '' ?>>
          <img src="<?= e(base_url($photo['image_path'])) ?>" alt="<?= e($item['product_name']) ?>">
        </div>
      <?php endforeach; ?>
      <?php if ($photoCount > 1): ?>
        <button class="bake-nav prev" type="button" data-prev aria-label="Previous photo">‹</button>
        <button class="bake-nav next" type="button" data-next aria-label="Next photo">›</button>
        <div class="bake-dots">
          <?php for ($i = 0; $i < $photoCount; $i++): ?>
            <button class="bake-dot <?= $i === 0 ? 'active' : '' ?>" type="button" aria-label="Photo <?= $i + 1 ?>"></button>
          <?php endfor; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <div class="bake-card-body">
    <span class="badge"><?= e($item['stock_note']) ?></span>
    <p class="muted"><?= e(SERVICE_NOTE) ?></p>
    <div class="bake-card-actions">
      <button class="btn btn-primary" type="button" data-open-modal="order-<?= (int) $item['id'] ?>">Order Now</button>
      <a class="btn btn-ghost" href="<?= e(wa_link(OWNER_WHATSAPP, 'Hi ' . SITE_NAME . ', I would like to ask about ' . $item['product_name'])) ?>" target="_blank" rel="noopener">WhatsApp</a>
    </div>
  </div>
</article>

<div class="modal" id="order-<?= (int) $item['id'] ?>" hidden>
  <form class="modal-card order-form"
        data-product="<?= e($item['product_name']) ?>"
        data-price="<?= e(money_lkr($item['price'])) ?>"
        data-when="<?= e($when) ?>">
    <h2>Order <?= e($item['product_name']) ?></h2>
    <p class="muted">This bakery order form opens WhatsApp with your cake details ready to send.</p>
    <p class="form-error" hidden></p>
    <label>Name</label>
    <input name="customer_name" value="<?= e($orderName) ?>" required>
    <label>Phone Number</label>
    <input name="customer_phone" value="<?= e($orderPhone) ?>" required>
    <label>Delivery Address</label>
    <textarea name="delivery_address" required placeholder="House, street, city"></textarea>
    <div class="hero-actions">
      <button class="btn btn-primary" type="submit">Send Order</button>
      <button class="btn btn-ghost" type="button" data-close-modal>Cancel</button>
    </div>
  </form>
</div>
