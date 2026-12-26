  </main>

  <footer class="site-footer">
    <div class="site-footer-inner">
      <div>
        <strong><?= e(SITE_NAME) ?></strong>
        <p><?= e(SITE_TAGLINE) ?></p>
        <p>Official website of this home bakery. Cake orders are taken on WhatsApp or through a Cake Parlour customer account.</p>
      </div>
      <div>
        <p><?= e(format_display_phone(OWNER_PHONE_PRIMARY)) ?></p>
        <?php if (OWNER_PHONE_SECONDARY !== ''): ?>
          <p><?= e(format_display_phone(OWNER_PHONE_SECONDARY)) ?></p>
        <?php endif; ?>
        <p><?= e(OWNER_LOCATION) ?></p>
        <p>Founder: <?= e(FOUNDER_NAME) ?></p>
      </div>
      <div class="site-footer-links">
        <p><a href="<?= e(base_url('about.php')) ?>">About the bakery</a></p>
        <p><a href="<?= e(base_url('updates.php')) ?>">Today’s bakes</a></p>
        <p><a href="<?= e(base_url('privacy.php')) ?>">Privacy</a></p>
        <p><a href="<?= e(wa_link(OWNER_WHATSAPP, order_whatsapp_intro())) ?>" target="_blank" rel="noopener">Order on WhatsApp</a></p>
      </div>
    </div>
  </footer>

  <button class="catch-cake" type="button" data-order-url="<?= e(base_url('updates.php')) ?>" aria-label="Catch the cake">
    <span class="catch-cake-copy">Catch me</span>
    <span class="catch-cake-emoji" aria-hidden="true">🎂</span>
  </button>

  <script>
    window.SITE = {
      name: <?= json_encode(SITE_NAME, JSON_UNESCAPED_UNICODE) ?>,
      whatsapp: <?= json_encode(normalize_lk_phone(OWNER_WHATSAPP)) ?>
    };
  </script>
  <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>
