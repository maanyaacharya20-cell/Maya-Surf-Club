<?php
header('Content-Type: application/json; charset=utf-8');
include "db.php";

if (empty($DB_CONNECTED) || !$conn) {
    http_response_code(503);
    echo json_encode(array("error" => "offline"));
    exit;
}

$res = $conn->query("SELECT post_id, name, title, content, created_at FROM blog_posts WHERE status='published' ORDER BY created_at DESC LIMIT 50");
if (!$res) {
    http_response_code(500);
    echo json_encode(array("error" => "database"));
    exit;
}

$rows = array();
while ($row = $res->fetch_assoc()) {
    $rows[] = array(
        "post_id" => (int)$row["post_id"],
        "name" => (string)$row["name"],
        "title" => (string)$row["title"],
        "content" => (string)$row["content"],
        "created_at" => (string)$row["created_at"],
    );
}

echo json_encode($rows);
$conn->close();

?>

