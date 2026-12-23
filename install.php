<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$messages = [];
$error = null;
$locked = is_file(INSTALL_LOCK);

function install_pdo(?string $dbName = null): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET;
    if ($dbName !== null && $dbName !== '') {
        $dsn .= ';dbname=' . $dbName;
    }

    return new PDO(
        $dsn,
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}

function install_database(): PDO
{
    $dbName = str_replace('`', '', DB_NAME);

    try {
        return install_pdo($dbName);
    } catch (Throwable $e) {
        try {
            $pdo = install_pdo();
            $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . $dbName . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo->exec('USE `' . $dbName . '`');
            return $pdo;
        } catch (Throwable $createError) {
            throw new RuntimeException(
                'Could not open database ' . $dbName . '. On InfinityFree, create the MySQL database in the control panel first, then put the sqlXXX.infinityfree.com details in config/config.local.php. ' . $createError->getMessage()
            );
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$locked) {
    try {
        $pdo = install_database();
        $sql = file_get_contents(__DIR__ . '/sql/schema.sql');
        if ($sql === false) {
            throw new RuntimeException('Could not read sql/schema.sql');
        }
        $pdo->exec($sql);

        $hash = password_hash(ADMIN_SETUP_PASSWORD, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)
            ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)');
        $stmt->execute([ADMIN_USERNAME, $hash]);

        foreach ([UPLOAD_GALLERY, UPLOAD_UPDATES] as $dir) {
            if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
                throw new RuntimeException('Could not create upload folders.');
            }
        }

        if (file_put_contents(INSTALL_LOCK, date('c')) === false) {
            throw new RuntimeException('Database is ready, but install.lock could not be written. Make the site folder writable.');
        }

        $messages[] = DB_NAME . ' is ready.';
        $messages[] = 'Admin panel: AdmintheCakeParlour.php';
        $messages[] = 'Setup is now locked. Delete install.lock only if you need to run setup again.';
        $locked = true;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$already = false;
try {
    $check = install_pdo(DB_NAME);
    $already = (bool) $check->query("SHOW TABLES LIKE 'users'")->fetch();
} catch (Throwable $e) {
    $already = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setup · <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="icon" href="<?= htmlspecialchars(LOGO_PATH, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="wrap main">
    <section class="auth-shell">
      <div class="auth-card">
        <p class="eyebrow">First-time setup</p>
        <h1>Connect <?= htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="lead"><?= htmlspecialchars(SETUP_LEAD, ENT_QUOTES, 'UTF-8') ?></p>
        <?php if ($error): ?>
          <div class="flash flash-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php foreach ($messages as $message): ?>
          <div class="flash flash-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endforeach; ?>
        <?php if ($locked): ?>
          <div class="flash flash-info">Setup is locked. The website is ready to use.</div>
        <?php elseif ($already && !$messages): ?>
          <div class="flash flash-info"><?= htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') ?> is already installed.</div>
        <?php endif; ?>
        <?php if (!$locked): ?>
          <form method="post">
            <button class="btn btn-primary" type="submit"><?= $already ? 'Repair / update setup' : 'Create database' ?></button>
          </form>
        <?php endif; ?>
        <p><a href="index.php">Go to the website</a></p>
      </div>
    </section>
  </main>
</body>
</html>
