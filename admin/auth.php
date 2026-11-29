<?php
/** Secure, server-side administrator session helpers (PHP deployment). */
declare(strict_types=1);

function sfAdminSession(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_name('sf_admin_session');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/admin', 'secure' => $secure,
        'httponly' => true, 'samesite' => 'Strict'
    ]);
    session_start();
    header('Cache-Control: no-store, private');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
}
function sfAdminIsAuthenticated(): bool {
    return !empty($_SESSION['sf_admin_id']) &&
        !empty($_SESSION['sf_admin_login_time']) &&
        (time() - (int) $_SESSION['sf_admin_login_time']) < 28800;
}
function sfAdminRequire(): void {
    if (sfAdminIsAuthenticated()) return;
    header('Location: login.php', true, 302);
    exit;
}
function sfAdminCsrf(): string {
    if (empty($_SESSION['sf_admin_csrf'])) {
        $_SESSION['sf_admin_csrf'] = bin2hex(random_bytes(24));
    }
    return (string) $_SESSION['sf_admin_csrf'];
}
function sfAdminCheckCsrf(?string $token): bool {
    return is_string($token) && hash_equals(sfAdminCsrf(), $token);
}
