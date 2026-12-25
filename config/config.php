<?php
declare(strict_types=1);

require_once __DIR__ . '/brand.php';

$httpHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$isLocalHost = $httpHost === 'localhost'
    || $httpHost === '127.0.0.1'
    || str_starts_with($httpHost, 'localhost:')
    || str_starts_with($httpHost, '127.0.0.1:');

$localConfig = [];
$localConfigFile = __DIR__ . '/config.local.php';
if (!$isLocalHost && is_file($localConfigFile)) {
    $loaded = require $localConfigFile;
    if (is_array($loaded)) {
        $localConfig = $loaded;
    }
}

define('DB_HOST', (string) ($localConfig['db_host'] ?? '127.0.0.1'));
define('DB_NAME', (string) ($localConfig['db_name'] ?? 'CakeParlour_DB'));
define('DB_USER', (string) ($localConfig['db_user'] ?? 'root'));
define('DB_PASS', (string) ($localConfig['db_pass'] ?? ''));
define('DB_CHARSET', 'utf8mb4');

define('ADMIN_USERNAME', (string) ($localConfig['admin_username'] ?? 'Shameeha_Shiyam'));
define('ADMIN_SETUP_PASSWORD', (string) ($localConfig['admin_password'] ?? 'SSTCP9876'));
define('UPLOAD_MAX_BYTES', 5 * 1024 * 1024);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp']);

define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_GALLERY', ROOT_PATH . '/uploads/gallery');
define('UPLOAD_UPDATES', ROOT_PATH . '/uploads/updates');
define('INSTALL_LOCK', ROOT_PATH . '/install.lock');
