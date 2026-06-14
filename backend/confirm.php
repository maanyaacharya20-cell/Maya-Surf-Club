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

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: ../admin.php');
    exit;
}

$stmt = $conn->prepare('SELECT name, email, activity, date, participants, course_type FROM bookings WHERE booking_id = ?');
if (!$stmt) {
    error_log('Confirm booking prepare failed: ' . $conn->error);
    header('Location: ../admin.php');
    exit;
}

$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$booking = ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
$stmt->close();

if (!$booking) {
    header('Location: ../admin.php');
    exit;
}

$stmt = $conn->prepare("UPDATE bookings SET status='confirmed' WHERE booking_id=?");
if (!$stmt || !$stmt->bind_param('i', $id) || !$stmt->execute()) {
    error_log('Error confirming booking: ' . $conn->error);
    header('Location: ../admin.php');
    exit;
}
$stmt->close();

$emailSent = sendBookingConfirmedEmail(
    $booking['email'],
    $booking['name'],
    [
        'activity' => $booking['activity'],
        'date' => $booking['date'],
        'participants' => $booking['participants'],
        'course_type' => $booking['course_type'],
    ]
);
if (!$emailSent) {
    error_log('Failed to send booking confirmed email to: ' . $booking['email']);
}

header('Location: ../admin.php?success=Booking+confirmed');
exit;
?>