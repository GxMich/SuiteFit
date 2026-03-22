<?php
/**
 * SuiteFit - Logout
 * Destroys session cleanly and redirects to login.
 */
require_once __DIR__ . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Destroy all session data
$_SESSION = [];

// Expire session cookie
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $p['path'],
        $p['domain'],
        $p['secure'],
        $p['httponly']
    );
}

session_destroy();

header('Location: ' . APP_URL . '/login.php');
exit;
