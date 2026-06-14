<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/email_helper.php';

requireAdminLogin();
$token = isset($_GET['csrf']) ? trim((string)$_GET['csrf']) : '';
if (!verifyCsrfToken($token)) {
    http_response_code(403);
    echo 'Permission denied.';
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$status = isset($_GET['status']) ? trim((string)$_GET['status']) : '';

if ($id <= 0) {
    header('Location: ../admin_career.php');
    exit;
}

$allowed = ['new', 'reviewed', 'shortlisted', 'rejected'];
if (!in_array($status, $allowed, true)) {
    header('Location: ../admin_career.php');
    exit;
}

// Fetch applicant details before updating status
$selectStmt = $conn->prepare('SELECT name, email FROM career WHERE id = ?');
if (!$selectStmt) {
    error_log('Career select prepare failed: ' . $conn->error);
    header('Location: ../admin_career.php');
    exit;
}

$selectStmt->bind_param('i', $id);
if (!$selectStmt->execute()) {
    error_log('Career select execute failed: ' . $selectStmt->error);
    $selectStmt->close();
    header('Location: ../admin_career.php');
    exit;
}

$result = $selectStmt->get_result();
$applicant = $result->fetch_assoc();
$selectStmt->close();

// Update status in database
$stmt = $conn->prepare('UPDATE career SET status=? WHERE id=?');
if ($stmt && $stmt->bind_param('si', $status, $id) && $stmt->execute()) {
    $stmt->close();
    
    // Send email notification if status is rejection or shortlist
    if ($applicant && ($status === 'rejected' || $status === 'shortlisted')) {
        $applicantName = isset($applicant['name']) ? (string)$applicant['name'] : '';
        $applicantEmail = isset($applicant['email']) ? (string)$applicant['email'] : '';
        
        if ($applicantEmail !== '') {
            if (!sendCareerStatusUpdateEmail($applicantEmail, $applicantName, $status)) {
                error_log('Career status email failed for: ' . $applicantEmail . ' with status: ' . $status);
            }
        }
    }
    
    header('Location: ../admin_career.php');
    exit;
}

error_log('Unable to update career status id: ' . $id . ' error: ' . $conn->error);
header('Location: ../admin_career.php');
exit;
?>

