<?php
require_once __DIR__ . '/../common/constants.php';
require_once __DIR__ . '/../include/security.php';

boot_session();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        (bool) $params['secure'],
        (bool) $params['httponly']
    );
}
session_destroy();

boot_session();
flash_set('info', 'You have been signed out.');
redirect_to(ADMIN_URL . 'login.php');
