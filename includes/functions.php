<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string
{
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base = rtrim($script, '/');
    if ($base === '/' || $base === '\\' || $base === '.') {
        $base = '';
    }
    $path = ltrim($path, '/');
    return $path === '' ? ($base === '' ? '/' : $base . '/') : $base . '/' . $path;
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function current_page(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
}

function asset_url(string $path): string
{
    $full = ROOT_PATH . '/' . ltrim($path, '/');
    $version = is_file($full) ? (string) filemtime($full) : (string) time();
    return base_url($path) . '?v=' . $version;
}

function logo_url(): string
{
    return asset_url(LOGO_PATH);
}

function site_bio_lines(): array
{
    $lines = preg_split('/\r\n|\r|\n/', SITE_BIO) ?: [];
    return array_values(array_filter(array_map('trim', $lines), static fn(string $line): bool => $line !== ''));
}

function format_intl_phone(string $phone): string
{
    $normalized = normalize_lk_phone($phone);
    if (preg_match('/^94([0-9]{2})([0-9]{3})([0-9]{4})$/', $normalized, $m)) {
        return '+94 ' . $m[1] . ' ' . $m[2] . ' ' . $m[3];
    }
    return $normalized !== '' ? '+' . $normalized : $phone;
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $letters = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $letters .= strtoupper(substr($part, 0, 1));
    }
    return $letters !== '' ? $letters : 'CP';
}

function site_counts(): array
{
    if (!db_available()) {
        return ['updates' => 0, 'photos' => 0, 'reviews' => 0, 'posts' => 0];
    }
    $updates = (int) db()->query('SELECT COUNT(*) FROM updates')->fetchColumn();
    $photos = (int) db()->query("SELECT COUNT(*) FROM gallery_photos WHERE status = 'kept'")->fetchColumn();
    $reviews = (int) db()->query('SELECT COUNT(*) FROM reviews')->fetchColumn();
    return [
        'updates' => $updates,
        'photos' => $photos,
        'reviews' => $reviews,
        'posts' => $updates + $photos,
    ];
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(400);
        exit('Invalid request token. Please go back and try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function digits_only(string $value): string
{
    return preg_replace('/\D+/', '', $value) ?? '';
}

function normalize_lk_phone(string $phone): string
{
    $digits = digits_only($phone);
    if ($digits === '') {
        return '';
    }
    if (str_starts_with($digits, '94') && strlen($digits) >= 11) {
        return $digits;
    }
    if (str_starts_with($digits, '0') && strlen($digits) >= 10) {
        return '94' . substr($digits, 1);
    }
    if (strlen($digits) === 9) {
        return '94' . $digits;
    }
    return $digits;
}

function is_valid_lk_phone(string $phone): bool
{
    $normalized = normalize_lk_phone($phone);
    return (bool) preg_match('/^94[0-9]{9}$/', $normalized);
}

function format_display_phone(string $phone): string
{
    $normalized = normalize_lk_phone($phone);
    if (preg_match('/^94([0-9]{2})([0-9]{3})([0-9]{4})$/', $normalized, $m)) {
        return '0' . $m[1] . ' ' . $m[2] . ' ' . $m[3];
    }
    return $phone;
}

function wa_link(string $phone, string $message): string
{
    $normalized = normalize_lk_phone($phone);
    return 'https://wa.me/' . $normalized . '?text=' . rawurlencode($message);
}

function site_origin(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host;
}

function absolute_url(string $path = ''): string
{
    return rtrim(site_origin(), '/') . base_url($path);
}

function taste_update_message(): string
{
    return 'Taste Update from ' . SITE_NAME . " 🍰\n" . TASTE_UPDATE_LINE . "\n" . absolute_url('updates.php');
}

function order_whatsapp_intro(): string
{
    return 'Hi ' . SITE_NAME . ', I would like to place an order.';
}

function instagram_tag(): string
{
    return '@' . INSTAGRAM_HANDLE;
}

function money_lkr(float|string $amount): string
{
    return 'Rs. ' . number_format((float) $amount, 2);
}

function stars_html(int $rating): string
{
    $rating = max(0, min(5, $rating));
    $html = '<span class="stars" aria-label="' . $rating . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $rating ? '★' : '☆';
    }
    $html .= '</span>';
    return $html;
}

function save_uploaded_image(array $file, string $destinationDir): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Please choose a photo to upload.');
    }
    if (($file['size'] ?? 0) > UPLOAD_MAX_BYTES) {
        throw new RuntimeException('Each photo must be 5MB or smaller.');
    }

    $tmp = $file['tmp_name'] ?? '';
    if (!is_uploaded_file($tmp)) {
        throw new RuntimeException('The uploaded file could not be verified.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp) ?: '';
    if (!isset(ALLOWED_IMAGE_TYPES[$mime])) {
        throw new RuntimeException('Photos must be JPG, PNG, or WEBP.');
    }

    $info = @getimagesize($tmp);
    if ($info === false) {
        throw new RuntimeException('That file is not a valid image.');
    }

    if (!is_dir($destinationDir) && !mkdir($destinationDir, 0775, true) && !is_dir($destinationDir)) {
        throw new RuntimeException('Upload folder is not writable.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . ALLOWED_IMAGE_TYPES[$mime];
    $target = rtrim($destinationDir, '/\\') . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($tmp, $target)) {
        throw new RuntimeException('Could not save the uploaded photo.');
    }

    return $filename;
}

function collect_uploaded_files(string $field): array
{
    if (empty($_FILES[$field])) {
        return [];
    }

    $bag = $_FILES[$field];
    if (!is_array($bag['name'])) {
        return [$bag];
    }

    $files = [];
    foreach ($bag['name'] as $i => $name) {
        if (($bag['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $files[] = [
            'name' => $name,
            'type' => $bag['type'][$i] ?? '',
            'tmp_name' => $bag['tmp_name'][$i] ?? '',
            'error' => $bag['error'][$i] ?? UPLOAD_ERR_NO_FILE,
            'size' => $bag['size'][$i] ?? 0,
        ];
    }
    return $files;
}

function delete_upload(string $relativePath): void
{
    $full = ROOT_PATH . '/' . ltrim(str_replace('\\', '/', $relativePath), '/');
    $realRoot = realpath(ROOT_PATH . '/uploads');
    $realFile = realpath($full);
    if ($realRoot && $realFile && str_starts_with($realFile, $realRoot) && is_file($realFile)) {
        unlink($realFile);
    }
}

function average_rating(): array
{
    $row = db()->query('SELECT COUNT(*) AS total, COALESCE(AVG(rating), 0) AS avg_rating FROM reviews')->fetch();
    return [
        'total' => (int) ($row['total'] ?? 0),
        'avg' => round((float) ($row['avg_rating'] ?? 0), 1),
    ];
}
