<?php
header('Content-Type: text/plain; charset=utf-8');
require_once "db.php";
require_once "csrf_helper.php";

if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$token = isset($_POST['csrf_token']) ? trim((string)$_POST['csrf_token']) : '';
if (!verifyCsrfToken($token)) {
    http_response_code(403);
    echo 'Unable to post your story currently.';
    exit;
}

$name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
$email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
$title = isset($_POST['title']) ? trim((string)$_POST['title']) : '';
$content = isset($_POST['content']) ? trim((string)$_POST['content']) : '';

if ($name === '' || $title === '' || $content === '') {
    http_response_code(400);
    echo 'Please fill in your name, title, and experience.';
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'Please enter a valid email address or leave it blank.';
    exit;
}

$stmt = $conn->prepare("INSERT INTO blog_posts (name,email,title,content,status) VALUES (?,?,?,?, 'published')");
if (!$stmt) {
    error_log('Blog submit prepare failed: ' . $conn->error);
    http_response_code(500);
    echo 'Unable to publish your post currently.';
    exit;
}

$stmt->bind_param("ssss", $name, $email, $title, $content);
if ($stmt->execute()) {
    echo 'Thanks! Your post is live on the blog.';
} else {
    error_log('Blog submit failed: ' . $stmt->error);
    http_response_code(500);
    echo 'Unable to publish your post currently.';
}

$stmt->close();
$conn->close();
?>

