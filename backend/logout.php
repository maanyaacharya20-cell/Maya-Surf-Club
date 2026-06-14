<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}
session_destroy();

$script = $_SERVER['SCRIPT_NAME'] ?? '';
$root = rtrim(dirname($script), '/\\');
if ($root === '' || $root === '.') {
    $loginUrl = '/adminlogin.php';
} else {
    $loginUrl = $root . '/adminlogin.php';
}
header('Location: ' . $loginUrl);
exit;
