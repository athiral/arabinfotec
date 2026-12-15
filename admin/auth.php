<?php
/**
 * Admin Authentication & Session Helpers for Arabinfotec Blog Admin.
 */

@ini_set('display_errors', '0');
@ini_set('display_startup_errors', '0');
@error_reporting(0);

while (ob_get_level() > 0) {
    @ob_end_clean();
}
ob_start(function (string $buffer): string {
    return (string)preg_replace(
        '/(<br\s*\/?>)?\s*<b>Warning<\/b>:\s*Module\s+"imagick"[^<]*?(line\s*<b>0<\/b>|<br\s*\/?>)?/i',
        '',
        $buffer
    );
});

if (session_status() === PHP_SESSION_NONE) {
    $cookieParams = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => $cookieParams['domain'],
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

define('AIT_ADMIN_USERNAME', 'admin');
define('AIT_ADMIN_PASSWORD', 'admin@2026');

function ait_admin_base_path(): string {
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return $dir;
}

function ait_site_base_path(): string {
    $adminBase = ait_admin_base_path();
    $siteBase = preg_replace('#/admin$#', '', $adminBase);
    return $siteBase === '' ? '/' : $siteBase . '/';
}

function ait_admin_is_logged_in(): bool {
    return !empty($_SESSION['ait_admin_logged_in']) && $_SESSION['ait_admin_logged_in'] === true;
}

function ait_admin_redirect(string $url): void {
    if (!headers_sent()) {
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }
        header('Location: ' . $url);
        exit;
    }
    $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    echo '<meta http-equiv="refresh" content="0;url=' . $safeUrl . '"><script>window.location.replace(' . json_encode($url) . ');</script>';
    exit;
}

function ait_admin_require_login(): void {
    if (!ait_admin_is_logged_in()) {
        ait_admin_redirect(ait_admin_base_path() . '/login');
    }
}

function ait_admin_attempt_login(string $username, string $password): bool {
    if (hash_equals(AIT_ADMIN_USERNAME, trim($username)) && hash_equals(AIT_ADMIN_PASSWORD, $password)) {
        session_regenerate_id(true);
        $_SESSION['ait_admin_logged_in'] = true;
        $_SESSION['ait_admin_user'] = AIT_ADMIN_USERNAME;
        $_SESSION['ait_admin_login_at'] = time();
        return true;
    }
    return false;
}

function ait_admin_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

function ait_admin_csrf_token(): string {
    if (empty($_SESSION['ait_admin_csrf'])) {
        $_SESSION['ait_admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['ait_admin_csrf'];
}

function ait_admin_verify_csrf(string $token): bool {
    $expected = $_SESSION['ait_admin_csrf'] ?? '';
    return $expected !== '' && hash_equals($expected, $token);
}
