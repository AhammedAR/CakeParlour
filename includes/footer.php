  </main>

  <footer class="site-footer">
    <div class="site-footer-inner">
      <div>
        <strong><?= e(SITE_NAME) ?></strong>
        <p><?= e(SITE_TAGLINE) ?></p>
        <p>Official Cake Parlour website.</p>
      </div>
      <div>
        <p><?= e(format_display_phone(OWNER_PHONE_PRIMARY)) ?></p>
        <?php if (OWNER_PHONE_SECONDARY !== ''): ?>
          <p><?= e(format_display_phone(OWNER_PHONE_SECONDARY)) ?></p>
        <?php endif; ?>
        <p><?= e(OWNER_LOCATION) ?></p>
        <p><a href="<?= e(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer"><?= e(instagram_tag()) ?> on Instagram</a></p>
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
