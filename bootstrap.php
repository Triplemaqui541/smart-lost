<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/otp.php';

// ---------- Session salama ----------
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,          // JS haiwezi kusoma cookie (inapunguza XSS)
    'samesite' => 'Strict',      // inapunguza CSRF
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

// ---------- Security headers ----------
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; frame-ancestors 'none'");

// ---------- Helpers ----------
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); // inazuia XSS
}

function redirect(string $path): never
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(419);
        exit('Ombi si halali (CSRF). Rudi nyuma na ujaribu tena.');
    }
}

function valid_password(string $p): bool
{
    return strlen($p) >= 8 && preg_match('/[A-Z]/', $p) && preg_match('/[a-z]/', $p) && preg_match('/\d/', $p);
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_role(array $roles): void
{
    require_login();
    if (!in_array($_SESSION['role'], $roles, true)) {
        AuditLog::log((int)$_SESSION['user_id'], 'ACCESS_DENIED', $_SERVER['REQUEST_URI'] ?? '');
        http_response_code(403);
        exit('403 - Huruhusiwi kuona ukurasa huu.');
    }
}

// ---------- Session timeout ----------
if (is_logged_in()) {
    if (time() - ($_SESSION['last_activity'] ?? 0) > SESSION_TIMEOUT) {
        $uid = (int)$_SESSION['user_id'];
        AuditLog::log($uid, 'SESSION_TIMEOUT');
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('error', 'Muda wa session umeisha. Tafadhali ingia tena.');
        redirect('login.php');
    }
    $_SESSION['last_activity'] = time();
}
