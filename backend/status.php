<?php
header('Content-Type: text/html; charset=utf-8');
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
    echo 'Use the booking status form.';
    exit;
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
if ($email === '') {
    echo 'Please enter your email.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Please enter a valid email address.';
    exit;
}

$stmt = $conn->prepare("SELECT activity, course_type, date, participants, status FROM bookings WHERE email = ? ORDER BY date DESC");
if (!$stmt) {
    error_log('Status query prepare failed: ' . $conn->error);
    echo 'Unable to retrieve booking status right now. Please try again later.';
    exit;
}

$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if (!empty($row['activity'])) {
            echo 'Activity: ' . htmlspecialchars((string)$row['activity']) . '<br>';
        }
        if (!empty($row['course_type'])) {
            echo 'Course: ' . htmlspecialchars((string)$row['course_type']) . '<br>';
        }
        if (!empty($row['date'])) {
            echo 'Date: ' . htmlspecialchars((string)$row['date']) . '<br>';
        }
        if (isset($row['participants']) && $row['participants'] !== '') {
            echo 'People: ' . htmlspecialchars((string)$row['participants']) . '<br>';
        }
        $st = isset($row['status']) ? (string)$row['status'] : 'unknown';
        $color = ($st === 'confirmed') ? 'green' : 'orange';
        echo 'Status: <b style="color:' . $color . '">' . htmlspecialchars($st) . '</b><br><hr>';
    }
} else {
    echo 'No booking found for this email.';
}

$stmt->close();
$conn->close();
