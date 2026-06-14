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
    header('Location: ../admin_career.php');
    exit;
}

$stmt = $conn->prepare('DELETE FROM career WHERE id=?');
if ($stmt && $stmt->bind_param('i', $id) && $stmt->execute()) {
    header('Location: ../admin_career.php');
    exit;
}

error_log('Unable to delete career id: ' . $id . ' error: ' . $conn->error);
header('Location: ../admin_career.php');
exit;
?>