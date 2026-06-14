<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/db.php';

requireAdminLogin();
$token = isset($_GET['csrf']) ? trim((string)$_GET['csrf']) : '';
if (!verifyCsrfToken($token)) {
    http_response_code(403);
    echo 'Permission denied.';
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: ../admin.php');
    exit;
}

$stmt = $conn->prepare('DELETE FROM bookings WHERE booking_id=?');
if ($stmt && $stmt->bind_param('i', $id) && $stmt->execute()) {
    header('Location: ../admin.php');
    exit;
}

error_log('Unable to delete booking id: ' . $id . ' error: ' . $conn->error);
header('Location: ../admin.php');
exit;
?>