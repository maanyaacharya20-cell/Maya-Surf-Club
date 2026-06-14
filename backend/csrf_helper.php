<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function getCsrfToken(): string {
    return generateCsrfToken();
}

function verifyCsrfToken(?string $token): bool {
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

if (isset($_GET['action']) && $_GET['action'] === 'get_token') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['token' => getCsrfToken()]);
    exit;
}
