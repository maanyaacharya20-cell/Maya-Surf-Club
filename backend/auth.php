<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAdminLoggedIn(): bool {
    return !empty($_SESSION['admin_id']);
}

function requireAdminLogin(): void {
    if (!isAdminLoggedIn()) {
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $root = rtrim(dirname($script), '/\\');
        if ($root === '' || $root === '.') {
            $loginUrl = '/adminlogin.php';
        } else {
            $loginUrl = $root . '/adminlogin.php';
        }
        header('Location: ' . $loginUrl);
        exit;
    }
}
