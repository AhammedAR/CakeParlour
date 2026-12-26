<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $user = false;
    if ($user !== false) {
        return $user;
    }

    $stmt = db()->prepare('SELECT id, name, whatsapp, created_at FROM users WHERE id = ?');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch() ?: null;
    if ($user === null) {
        unset($_SESSION['user_id']);
    }
    return $user;
}

function require_login(): array
{
    $user = current_user();
    if ($user) {
        return $user;
    }

    $next = current_page();
    flash('info', 'Create a free account or log in to continue.');
    redirect('login.php?next=' . urlencode($next));
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
}

function logout_user(): void
{
    unset($_SESSION['user_id']);
}

function is_admin(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('AdmintheCakeParlour.php');
    }
}

function login_admin(): void
{
    session_regenerate_id(true);
    $_SESSION['admin_logged_in'] = true;
}

function logout_admin(): void
{
    unset($_SESSION['admin_logged_in']);
}

function safe_next_page(?string $next): string
{
    $allowed = ['index.php', 'reviews.php', 'gallery.php', 'updates.php', 'contact.php', 'about.php', 'privacy.php'];
    $next = basename((string) $next);
    return in_array($next, $allowed, true) ? $next : 'index.php';
}
