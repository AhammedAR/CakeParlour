<?php
declare(strict_types=1);

/** @var array $item */
/** @var array $photos */
/** @var array|null $user */
$when = date('d M Y', strtotime($item['update_date'])) . ' · ' . date('g:i A', strtotime($item['update_time']));
$photoCount = count($photos);
?>
<article class="ig-post">
  <header class="ig-post-head">
    <span class="mini-avatar"><img src="<?= e(logo_url()) ?>" alt=""></span>
    <div>
      <strong><?= e(SITE_HANDLE) ?></strong>
      <small><?= e($when) ?></small>
    </div>
  </header>

  <?php if ($photos): ?>
    <div class="ig-media" <?= $photoCount > 1 ? 'data-carousel' : '' ?>>
      <?php foreach ($photos as $index => $photo): ?>
        <div class="ig-slide" <?= $index > 0 ? 'hidden' : '' ?>>
          <img src="<?= e(base_url($photo['image_path'])) ?>" alt="<?= e($item['product_name']) ?>">
        </div>
      <?php endforeach; ?>
      <?php if ($photoCount > 1): ?>
        <button class="ig-nav prev" type="button" data-prev aria-label="Previous photo">‹</button>
        <button class="ig-nav next" type="button" data-next aria-label="Next photo">›</button>
        <div class="ig-dots">
          <?php for ($i = 0; $i < $photoCount; $i++): ?>
            <button class="ig-dot <?= $i === 0 ? 'active' : '' ?>" type="button" aria-label="Photo <?= $i + 1 ?>"></button>
          <?php endfor; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <div class="ig-post-actions">
    <?php if (!empty($user)): ?>
      <button class="btn btn-primary" type="button" data-open-modal="order-<?= (int) $item['id'] ?>">Order Now</button>
    <?php else: ?>
      <a class="btn btn-primary" href="<?= e(base_url('login.php?next=updates.php')) ?>">Log in to order</a>
    <?php endif; ?>
    <a class="btn btn-ghost" href="<?= e(wa_link(OWNER_WHATSAPP, 'Hi ' . SITE_NAME . ', I would like to ask about ' . $item['product_name'])) ?>" target="_blank" rel="noopener">WhatsApp</a>
  </div>
  <div class="ig-post-body">
    <span class="badge"><?= e($item['stock_note']) ?></span>
    <p><strong><?= e($item['product_name']) ?></strong> · <span class="price"><?= e(money_lkr($item['price'])) ?></span></p>
    <p class="muted">Fresh from <?= e(SITE_NAME) ?> · <?= e(SERVICE_NOTE) ?></p>
  </div>
</article>

<?php if (!empty($user)): ?>
  <div class="modal" id="order-<?= (int) $item['id'] ?>" hidden>
    <form class="modal-card order-form"
          data-product="<?= e($item['product_name']) ?>"
          data-price="<?= e(money_lkr($item['price'])) ?>"
          data-when="<?= e($when) ?>">
      <h2>Order <?= e($item['product_name']) ?></h2>
      <p class="muted">We will open WhatsApp with your order ready to send.</p>
      <p class="form-error" hidden></p>
      <label>Name</label>
      <input name="customer_name" value="<?= e($user['name']) ?>" required>
      <label>Phone Number</label>
      <input name="customer_phone" value="<?= e(format_display_phone($user['whatsapp'])) ?>" required>
      <label>Delivery Address</label>
      <textarea name="delivery_address" required placeholder="House, street, city"></textarea>
      <div class="hero-actions">
        <button class="btn btn-primary" type="submit">Send Order</button>
        <button class="btn btn-ghost" type="button" data-close-modal>Cancel</button>
      </div>
    </form>
  </div>
<?php endif; ?>
