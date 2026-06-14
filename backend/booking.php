<?php
header('Content-Type: text/plain; charset=utf-8');
require_once "db.php";
require_once "csrf_helper.php";
require_once "email_helper.php";

if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$token = isset($_POST['csrf_token']) ? trim((string)$_POST['csrf_token']) : '';
if (!verifyCsrfToken($token)) {
    error_log('Booking failed: CSRF token mismatch. Token received: ' . substr((string)$token,0,64));
    http_response_code(403);
    echo 'Security check failed. Please reload the page and try again.';
    exit;
}

$name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
$email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
$activity = isset($_POST['activity']) ? trim((string)$_POST['activity']) : '';
$course_type = isset($_POST['course_type']) ? trim((string)$_POST['course_type']) : '';
$date = isset($_POST['date']) ? trim((string)$_POST['date']) : '';
$participants = isset($_POST['participants']) ? (int)$_POST['participants'] : 0;

if ($name === '' || $email === '' || $phone === '' || $activity === '' || $date === '' || $participants <= 0) {
    http_response_code(400);
    echo 'Please fill all required fields.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'Please provide a valid email address.';
    exit;
}

$stmt = $conn->prepare("INSERT INTO bookings (name,email,phone,activity,date,participants,course_type,status) VALUES (?,?,?,?,?,?,?,'pending')");
// allow verbose DB errors for local debugging
$isLocalRequest = isset($_SERVER['REMOTE_ADDR']) && in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1']);
if (!$stmt) {
    $err = $conn->error;
    error_log('Booking insert prepare failed: ' . $err . ' -- SQL: INSERT INTO bookings (name,email,phone,activity,date,participants,course_type,status)');
    http_response_code(500);
    if ($isLocalRequest) {
        echo 'Server error (prepare failed): ' . $err;
    } else {
        echo 'Server error: unable to save booking. Please try again later.';
    }
    exit;
}

$bindOk = $stmt->bind_param("sssssis", $name, $email, $phone, $activity, $date, $participants, $course_type);
if ($bindOk === false) {
    $berr = $stmt->error ?: $conn->error;
    error_log('Booking bind_param failed: ' . $berr . ' -- Params: ' . json_encode([$name,$email,$phone,$activity,$date,$participants,$course_type]));
    http_response_code(500);
    if ($isLocalRequest) {
        echo 'Server error (bind failed): ' . $berr;
    } else {
        echo 'Server error: unable to save booking. Please try again later.';
    }
    exit;
}

if ($stmt->execute()) {
    $booking = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'activity' => $activity,
        'date' => $date,
        'participants' => $participants,
        'course_type' => $course_type,
    ];
    $customerEmailSent = false;
    error_log('Attempting to send booking confirmation email to: ' . $email);
    try {
        $customerEmailSent = sendBookingConfirmationEmail($email, $name, $booking);
        error_log('Email sent result: ' . ($customerEmailSent ? 'SUCCESS' : 'FAILED'));
    } catch (Exception $e) {
        error_log('Booking confirmation email exception: ' . $e->getMessage());
    }
    try {
        error_log('Attempting to send admin notification');
        sendBookingNotificationToAdmin($booking);
    } catch (Exception $e) {
        error_log('Booking admin email notification failed: ' . $e->getMessage());
    }

    if ($customerEmailSent) {
        echo 'Booking successful! A confirmation email was sent to ' . $email . '.';
    } else {
        echo 'Booking successful! We saved your request.';
        if ($isLocalRequest) {
            echo ' (Email not sent: set MAIL_PASSWORD in .env to a Gmail App Password — see .env.example)';
        } else {
            echo ' We will confirm your booking soon.';
        }
    }
} else {
    $serr = $stmt->error ?: $conn->error;
    error_log('Booking insert failed: ' . $serr . ' -- Params: ' . json_encode([$name,$email,$phone,$activity,$date,$participants,$course_type]));
    http_response_code(500);
    if ($isLocalRequest) {
        echo 'Server error (execute failed): ' . $serr;
    } else {
        echo 'Server error: unable to save booking. Please try again later.';
    }
}

$stmt->close();
$conn->close();
?>
