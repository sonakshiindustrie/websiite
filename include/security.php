<?php
/**
 * Centralized session, CSRF, escaping, RBAC guard, URL, and flash-message helpers.
 */

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

function is_https_request(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
}

function boot_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    if (!headers_sent()) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => is_https_request(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site_url(string $path = ''): string
{
    $trimmed = ltrim($path, '/');
    return $trimmed === '' ? BASE_URL : BASE_URL . $trimmed;
}

function asset_url(string $relativePath): string
{
    $clean = ltrim($relativePath, '/');
    $fsPath = _APP_ROOT . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
    $ver = is_file($fsPath) ? (string) filemtime($fsPath) : APP_VERSION;
    return ASSETS_URL . $clean . '?v=' . rawurlencode($ver);
}

function canonical_url(string $path = ''): string
{
    $trimmed = ltrim($path, '/');
    return $trimmed === '' ? SITE_CANONICAL_ORIGIN . '/' : SITE_CANONICAL_ORIGIN . '/' . $trimmed;
}

function is_post(): bool
{
    return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) === 'POST';
}

function redirect_to(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string
{
    boot_session();
    if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(?string $token = null): bool
{
    boot_session();
    $submitted = $token ?? (string) ($_POST['_csrf_token'] ?? '');
    $expected = (string) ($_SESSION['_csrf_token'] ?? '');
    return $submitted !== '' && $expected !== '' && hash_equals($expected, $submitted);
}

function require_csrf(?string $redirectUrl = null): void
{
    if (!csrf_verify()) {
        if ($redirectUrl !== null && $redirectUrl !== '') {
            flash_set('error', 'Your session expired or the form token was invalid. Please try again.');
            redirect_to($redirectUrl);
        }
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
}

function flash_set(string $type, string $message): void
{
    boot_session();
    if (!isset($_SESSION['_flashes']) || !is_array($_SESSION['_flashes'])) {
        $_SESSION['_flashes'] = [];
    }
    $_SESSION['_flashes'][] = [
        'type'    => in_array($type, ['success', 'error', 'warning', 'info'], true) ? $type : 'info',
        'message' => $message,
    ];
}

function flash_pull(): array
{
    boot_session();
    $flashes = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);
    return is_array($flashes) ? $flashes : [];
}

function is_logged_in(): bool
{
    boot_session();
    return !empty($_SESSION['username']) && !empty($_SESSION['user_uuid']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash_set('info', 'Please sign in to continue.');
        redirect_to(ADMIN_URL . 'login.php');
    }
}

/**
 * Staff guard: preserves existing role behavior where ADMIN, DESIGNER, REVIEWER
 * may access the drawing portal, while ROLE_USER is redirected to the public homepage.
 */
function require_staff(): void
{
    require_login();
    if (($_SESSION['role'] ?? ROLE_USER) === ROLE_USER) {
        flash_set('warning', 'Your account does not have staff portal permissions yet.');
        redirect_to(BASE_URL);
    }
}

/**
 * Admin-only guard: restricts Dashboard analytics and User Management to ROLE_ADMIN.
 */
function require_admin(): void
{
    require_staff();
    if (($_SESSION['role'] ?? '') !== ROLE_ADMIN) {
        flash_set('warning', 'Administrator privileges are required to view that page.');
        redirect_to(ADMIN_URL . 'drawing-number.php');
    }
}

function is_valid_pdf_filename(?string $filename): bool
{
    if ($filename === null || $filename === '') {
        return false;
    }
    return preg_match('/^pdf_[a-f0-9-]+\.pdf$/i', $filename) === 1;
}

function pdf_preview_url(?string $filename): string
{
    if (!is_valid_pdf_filename($filename)) {
        return '';
    }
    return ADMIN_URL . 'download.php?file=' . rawurlencode((string) $filename);
}

function pdf_download_url(?string $filename): string
{
    if (!is_valid_pdf_filename($filename)) {
        return '';
    }
    return ADMIN_URL . 'download.php?file=' . rawurlencode((string) $filename) . '&mode=download';
}
