<?php
/**
 * Admin Authentication Check
 * Include this file at the top of all admin pages
 * 
 * Usage: require_once __DIR__ . '/admin/auth-check.php';
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in and session is valid
if (empty($_SESSION['admin_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // Not logged in, redirect to login
    header('Location: adminlogin.php');
    exit;
}

// Set current admin info
define('CURRENT_ADMIN_EMAIL', $_SESSION['admin_email'] ?? 'Unknown Admin');
define('CURRENT_ADMIN_ID', $_SESSION['admin_id'] ?? 0);
define('LOGIN_TIME', $_SESSION['login_time'] ?? time());

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: hopa.html');
    exit;
}

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function getLogoutUrl() {
    return 'adminlogin.php?action=logout';
}

function getAdminEmail() {
    return CURRENT_ADMIN_EMAIL;
}
?>
