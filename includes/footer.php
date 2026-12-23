    </main>
  </div>

  <nav class="ig-tabbar" aria-label="Primary">
    <?php
      $tabs = [
          'index.php' => ['label' => 'Home', 'icon' => 'home'],
          'gallery.php' => ['label' => 'Gallery', 'icon' => 'grid'],
          'updates.php' => ['label' => 'Updates', 'icon' => 'plus'],
          'reviews.php' => ['label' => 'Reviews', 'icon' => 'heart'],
          'contact.php' => ['label' => 'Contact', 'icon' => 'chat'],
      ];
      foreach ($tabs as $file => $item):
    ?>
      <a class="<?= current_page() === $file ? 'active' : '' ?>" href="<?= e(base_url($file)) ?>">
        <?= nav_icon($item['icon']) ?>
        <span><?= e($item['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <script>
    window.SITE = {
      name: <?= json_encode(SITE_NAME, JSON_UNESCAPED_UNICODE) ?>,
      whatsapp: <?= json_encode(normalize_lk_phone(OWNER_WHATSAPP)) ?>
    };
  </script>
  <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>
