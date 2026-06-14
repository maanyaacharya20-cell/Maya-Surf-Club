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
    http_response_code(403);
    echo 'Unable to submit your application currently.';
    exit;
}

// Validate form fields
$name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
$email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
$role = isset($_POST['role']) ? trim((string)$_POST['role']) : '';
$message = isset($_POST['message']) ? trim((string)$_POST['message']) : '';

if ($name === '' || $email === '' || $phone === '' || $role === '') {
    http_response_code(400);
    echo 'Please complete all required fields.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'Please provide a valid email address.';
    exit;
}

// Check resume file
if (!isset($_FILES['resume']) || !isset($_FILES['resume']['tmp_name'])) {
    http_response_code(400);
    echo 'Resume file missing.';
    exit;
}

$filename = (string)($_FILES['resume']['name'] ?? '');
$tempname = (string)($_FILES['resume']['tmp_name'] ?? '');
$err = (int)($_FILES['resume']['error'] ?? 0);

if ($err !== 0 || $tempname === '') {
    http_response_code(400);
    echo 'Resume upload failed.';
    exit;
}

$lower = strtolower($filename);
if (substr($lower, -4) !== '.pdf') {
    http_response_code(400);
    echo 'Resume must be a PDF.';
    exit;
}

// Save resume file
$safeBase = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($filename));
$uniqueName = time() . '_' . $safeBase;

$uploadsDir = realpath(__DIR__ . '/../uploads');
if ($uploadsDir === false) {
    @mkdir(__DIR__ . '/../uploads', 0777, true);
    $uploadsDir = realpath(__DIR__ . '/../uploads');
}
if ($uploadsDir === false) {
    error_log('Career upload folder missing or cannot be created.');
    http_response_code(500);
    echo 'Unable to save your resume. Please try again later.';
    exit;
}

$targetPath = $uploadsDir . DIRECTORY_SEPARATOR . $uniqueName;
if (!move_uploaded_file($tempname, $targetPath)) {
    error_log('Career resume upload failed: ' . $filename);
    http_response_code(500);
    echo 'Unable to save your resume. Please try again later.';
    exit;
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO career (name,email,phone,role,message,resume,status) VALUES (?,?,?,?,?,?,'new')");
if (!$stmt) {
    error_log('Career insert prepare failed: ' . $conn->error);
    http_response_code(500);
    echo 'Unable to submit your application currently.';
    exit;
}

$stmt->bind_param("ssssss", $name, $email, $phone, $role, $message, $uniqueName);

if ($stmt->execute()) {
    $stmt->close();

    $applicant = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'role' => $role,
        'message' => $message,
        'resume' => $uniqueName,
    ];

    if (!sendCareerNotificationToAdmin($applicant)) {
        error_log('Career admin notification failed for: ' . $email);
    }
    if (!sendCareerApplicationEmail($email, $name, $role)) {
        error_log('Career applicant confirmation email failed for: ' . $email);
    }

    http_response_code(200);
    echo 'Application submitted! We will review it and get back to you soon.';
    exit;
} else {
    error_log('Career insert failed: ' . $stmt->error);
    http_response_code(500);
    echo 'Unable to submit your application currently.';
    exit;
}

$stmt->close();
?>