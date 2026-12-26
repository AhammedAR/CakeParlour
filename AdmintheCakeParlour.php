<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$tab = $_GET['tab'] ?? 'overview';
$allowedTabs = ['overview', 'updates', 'gallery', 'reviews', 'customers', 'messages'];
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'overview';
}

$loginError = null;

if (isset($_GET['logout'])) {
    logout_admin();
    redirect('AdmintheCakeParlour.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'admin_login') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT * FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        login_admin();
        redirect('AdmintheCakeParlour.php');
    }
    $loginError = 'Those admin details are not correct.';
}

if (!is_admin()) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Admin · <?= e(SITE_NAME) ?></title>
      <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
    </head>
    <body class="admin-body admin-login">
      <form class="auth-card" method="post">
        <img class="auth-logo" src="<?= e(logo_url()) ?>" alt="<?= e(SITE_NAME) ?>">
        <p class="eyebrow">Bakery owner login</p>
        <h1><?= e(SITE_NAME) ?></h1>
        <p class="lead">This page is for the bakery owner to manage cakes, photos, and reviews.</p>
        <?php if ($loginError): ?><div class="flash flash-error"><?= e($loginError) ?></div><?php endif; ?>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="admin_login">
        <label for="username">Username</label>
        <input id="username" name="username" required>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        <div class="hero-actions">
          <button class="btn btn-primary" type="submit">Enter admin panel</button>
        </div>
      </form>
    </body>
    </html>
    <?php
    exit;
}

require_admin();
$notice = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'create_update') {
            $product = trim((string) ($_POST['product_name'] ?? ''));
            $date = (string) ($_POST['update_date'] ?? '');
            $time = (string) ($_POST['update_time'] ?? '');
            $price = (string) ($_POST['price'] ?? '');
            $stock = (string) ($_POST['stock_note'] ?? '');
            $files = collect_uploaded_files('photos');

            if ($product === '' || $date === '' || $time === '' || $price === '' || $stock === '') {
                throw new RuntimeException('Please fill in product name, date, time, price, and stock note.');
            }
            if (!is_numeric($price) || (float) $price < 0) {
                throw new RuntimeException('Please enter a valid price.');
            }
            if (count($files) < 1 || count($files) > 4) {
                throw new RuntimeException('Please upload between 1 and 4 photos.');
            }

            db()->beginTransaction();
            $stmt = db()->prepare('INSERT INTO updates (product_name, update_date, update_time, price, stock_note) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$product, $date, $time, $price, $stock]);
            $updateId = (int) db()->lastInsertId();

            $photoInsert = db()->prepare('INSERT INTO update_photos (update_id, image_path, sort_order) VALUES (?, ?, ?)');
            foreach ($files as $index => $file) {
                $filename = save_uploaded_image($file, UPLOAD_UPDATES);
                $photoInsert->execute([$updateId, 'uploads/updates/' . $filename, $index + 1]);
            }
            db()->commit();
            $notice = 'Update published. Use Customers to send each WhatsApp Taste Update.';
            $tab = 'customers';
        }

        if ($action === 'delete_update') {
            $id = (int) ($_POST['id'] ?? 0);
            $photos = db()->prepare('SELECT image_path FROM update_photos WHERE update_id = ?');
            $photos->execute([$id]);
            foreach ($photos->fetchAll() as $photo) {
                delete_upload($photo['image_path']);
            }
            db()->prepare('DELETE FROM updates WHERE id = ?')->execute([$id]);
            $notice = 'Update deleted.';
            $tab = 'updates';
        }

        if ($action === 'keep_photo') {
            db()->prepare("UPDATE gallery_photos SET status = 'kept' WHERE id = ?")->execute([(int) ($_POST['id'] ?? 0)]);
            $notice = 'Photo kept in the gallery.';
            $tab = 'gallery';
        }

        if ($action === 'delete_photo') {
            $id = (int) ($_POST['id'] ?? 0);
            $stmt = db()->prepare('SELECT image_path FROM gallery_photos WHERE id = ?');
            $stmt->execute([$id]);
            $photo = $stmt->fetch();
            if ($photo) {
                delete_upload($photo['image_path']);
                db()->prepare('DELETE FROM gallery_photos WHERE id = ?')->execute([$id]);
            }
            $notice = 'Photo deleted.';
            $tab = 'gallery';
        }

        if ($action === 'delete_review') {
            db()->prepare('DELETE FROM reviews WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
            $notice = 'Review deleted.';
            $tab = 'reviews';
        }
    } catch (Throwable $e) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        $error = $e->getMessage();
    }
}

$counts = [
    'customers' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'reviews' => (int) db()->query('SELECT COUNT(*) FROM reviews')->fetchColumn(),
    'pending' => (int) db()->query("SELECT COUNT(*) FROM gallery_photos WHERE status = 'pending'")->fetchColumn(),
    'updates' => (int) db()->query('SELECT COUNT(*) FROM updates')->fetchColumn(),
];
$updates = db()->query('SELECT * FROM updates ORDER BY id DESC')->fetchAll();
$photos = db()->query('SELECT g.*, u.name, u.whatsapp FROM gallery_photos g JOIN users u ON u.id = g.user_id ORDER BY g.id DESC')->fetchAll();
$reviews = db()->query('SELECT r.*, u.name, u.whatsapp FROM reviews r JOIN users u ON u.id = r.user_id ORDER BY r.id DESC')->fetchAll();
$customers = db()->query('SELECT id, name, whatsapp, created_at FROM users ORDER BY id DESC')->fetchAll();
$messages = db()->query('SELECT * FROM contact_messages ORDER BY id DESC')->fetchAll();
$tasteMessage = taste_update_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin · <?= e(SITE_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
</head>
<body class="admin-body">
  <div class="wrap">
    <div class="admin-top">
      <div>
        <p class="eyebrow">Admin panel</p>
        <h1><?= e(SITE_NAME) ?></h1>
      </div>
      <div class="hero-actions">
        <a class="btn btn-ghost" href="<?= e(base_url('index.php')) ?>">View site</a>
        <a class="btn btn-ghost" href="<?= e(base_url('AdmintheCakeParlour.php?logout=1')) ?>">Log out</a>
      </div>
    </div>

    <nav class="admin-tabs">
      <?php foreach ($allowedTabs as $item): ?>
        <a class="<?= $tab === $item ? 'active' : '' ?>" href="<?= e(base_url('AdmintheCakeParlour.php?tab=' . $item)) ?>"><?= e(ucfirst($item)) ?></a>
      <?php endforeach; ?>
    </nav>

    <?php if ($notice): ?><div class="flash flash-success"><?= e($notice) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>

    <?php if ($tab === 'overview'): ?>
      <section class="stats">
        <div class="stat"><strong><?= $counts['customers'] ?></strong><span>Customers</span></div>
        <div class="stat"><strong><?= $counts['reviews'] ?></strong><span>Reviews</span></div>
        <div class="stat"><strong><?= $counts['pending'] ?></strong><span>Photos waiting</span></div>
        <div class="stat"><strong><?= $counts['updates'] ?></strong><span>Updates</span></div>
      </section>
      <div class="admin-panel">
        <h2>Owner tools</h2>
        <p>Keep or delete gallery photos, remove fake reviews, post product updates, and send each customer a one-click WhatsApp Taste Update.</p>
      </div>
    <?php endif; ?>

    <?php if ($tab === 'updates'): ?>
      <div class="admin-panel">
        <h2>Post an update</h2>
        <form method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="create_update">
          <label>Product name</label>
          <input name="product_name" required>
          <label>Date</label>
          <input type="date" name="update_date" required>
          <label>Time</label>
          <input type="time" name="update_time" required>
          <label>Price (Rs.)</label>
          <input type="number" step="0.01" min="0" name="price" required>
          <label>Stock note</label>
          <select name="stock_note" required>
            <option value="Limited delivery">Limited delivery</option>
            <option value="Only few left">Only few left</option>
          </select>
          <label>Photos (1 to 4)</label>
          <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
          <div class="hero-actions">
            <button class="btn btn-primary" type="submit">Publish update</button>
          </div>
        </form>
      </div>
      <div class="admin-panel" style="margin-top:16px;">
        <h2>Posted updates</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Product</th><th>When</th><th>Price</th><th>Note</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($updates as $item): ?>
              <tr>
                <td><?= e($item['product_name']) ?></td>
                <td><?= e($item['update_date'] . ' ' . $item['update_time']) ?></td>
                <td><?= e(money_lkr($item['price'])) ?></td>
                <td><?= e($item['stock_note']) ?></td>
                <td>
                  <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_update">
                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                    <button class="btn btn-danger" type="submit">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($tab === 'gallery'): ?>
      <div class="admin-panel">
        <h2>Photo gallery</h2>
        <p>Keep a photo to show it publicly, or delete it.</p>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Photo</th><th>Customer</th><th>Caption</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($photos as $photo): ?>
              <tr>
                <td><img class="thumb" src="<?= e(base_url($photo['image_path'])) ?>" alt=""></td>
                <td><?= e($photo['name']) ?><br><?= e(format_display_phone($photo['whatsapp'])) ?></td>
                <td><?= e($photo['caption'] ?: '—') ?></td>
                <td><?= e($photo['status']) ?></td>
                <td>
                  <?php if ($photo['status'] !== 'kept'): ?>
                    <form method="post" style="display:inline;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="keep_photo">
                      <input type="hidden" name="id" value="<?= (int) $photo['id'] ?>">
                      <button class="btn btn-keep" type="submit">Keep</button>
                    </form>
                  <?php endif; ?>
                  <form method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_photo">
                    <input type="hidden" name="id" value="<?= (int) $photo['id'] ?>">
                    <button class="btn btn-danger" type="submit">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($tab === 'reviews'): ?>
      <div class="admin-panel">
        <h2>Reviews</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Customer</th><th>Rating</th><th>Review</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($reviews as $review): ?>
              <tr>
                <td><?= e($review['name']) ?></td>
                <td><?= (int) $review['rating'] ?>/5</td>
                <td><?= e($review['comment']) ?></td>
                <td>
                  <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_review">
                    <input type="hidden" name="id" value="<?= (int) $review['id'] ?>">
                    <button class="btn btn-danger" type="submit">Delete fake review</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($tab === 'customers'): ?>
      <div class="admin-panel">
        <h2>Customers / Signups</h2>
        <p>This list is private. Send Update opens a WhatsApp chat for that customer only. There is no bulk bot sending.</p>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Name</th><th>WhatsApp Number</th><th>Signup Date</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($customers as $customer): ?>
              <tr>
                <td><?= e($customer['name']) ?></td>
                <td><?= e(format_display_phone($customer['whatsapp'])) ?></td>
                <td><?= e(date('d M Y', strtotime($customer['created_at']))) ?></td>
                <td>
                  <a class="btn btn-primary" target="_blank" rel="noopener" href="<?= e(wa_link($customer['whatsapp'], $tasteMessage)) ?>">Send Update</a>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($tab === 'messages'): ?>
      <div class="admin-panel">
        <h2>Contact messages</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Name</th><th>Phone</th><th>Message</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($messages as $message): ?>
              <tr>
                <td><?= e($message['name']) ?></td>
                <td><?= e(format_display_phone($message['phone'])) ?></td>
                <td><?= e($message['message']) ?></td>
                <td><?= e($message['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
