<?php
// Check admin authentication
require_once __DIR__ . '/admin/auth-check.php';
require_once __DIR__ . '/backend/csrf_helper.php';
require_once __DIR__ . '/backend/db.php';

$csrfToken = getCsrfToken();

$result = false;
if (!empty($DB_CONNECTED) && $conn) {
  $sql = "SELECT * FROM career";
  $result = @$conn->query($sql);
  if (!$result) {
    error_log('Career query failed: ' . ($conn ? $conn->error : 'no connection'));
    $result = false;
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Career Applications</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{font-family:Arial;background:#f5f5f5;margin:0;padding:0;}

.admin-header {
  background: #0b4f6c;
  color: white;
  padding: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.admin-header h1 {
  margin: 0;
  font-size: 24px;
}

.admin-header-right {
  display: flex;
  gap: 20px;
  align-items: center;
}

.admin-header-right .user-info {
  font-size: 14px;
}

.logout-btn {
  background: #d32f2f;
  color: white;
  padding: 8px 16px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  text-decoration: none;
  font-weight: bold;
  transition: background 0.3s;
}

.logout-btn:hover {
  background: #b71c1c;
}

.wrap {
  padding: 24px;
  max-width: 1100px;
  margin: 0 auto;
}

h1{margin:0 0 16px;text-align:center;}
.wrap{max-width:1100px;margin:0 auto;}
.toolbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin:8px 0 18px;}
.pill{background:#0b4f6c;color:#fff;border-radius:999px;padding:8px 14px;font-size:12px;letter-spacing:.04em;}
table{border-collapse:collapse;width:100%;background:#fff;box-shadow:0 0 10px rgba(0,0,0,0.08);border-radius:10px;overflow:hidden;}
th,td{padding:12px;text-align:center;border-bottom:1px solid #eee;vertical-align:top;}
th{background:#0b4f6c;color:#fff;font-size:12px;letter-spacing:.06em;text-transform:uppercase;}
tr:nth-child(even){background:#fafafa;}
a{color:#0b4f6c;text-decoration:none;font-weight:700;}
.act a{margin:0 6px;white-space:nowrap;display:inline-block;}
.danger{color:#b00020;}
.ok{color:#137333;}
.muted{color:#666;font-weight:600;}
.msg{max-width:280px;text-align:left;white-space:pre-wrap;word-break:break-word;}
@media(max-width:820px){
  body{padding:12px;}
  table{display:block;overflow-x:auto;}
}
</style>

</head>

<body>

<!-- Admin Header with Logout -->
<div class="admin-header">
  <h1>Career Applications</h1>
  <div class="admin-header-right">
    <a href="?action=logout" class="logout-btn">Logout</a>
  </div>
</div>

<div class="wrap">
  <div class="toolbar">
    <a href="admin.php" style="padding:8px 14px;border-radius:6px;background:#0b4f6c;color:#fff;text-decoration:none;font-weight:700;">← Back to Dashboard</a>
  </div>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Role</th>
<th>Message</th>
<th>Resume</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php if ($result && $result->num_rows > 0) { ?>
  <?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['phone']); ?></td>
<td><?php echo htmlspecialchars($row['role']); ?></td>
<td class="msg"><?php echo htmlspecialchars($row['message']); ?></td>

<td>
<a href="uploads/<?php echo rawurlencode((string)$row['resume']); ?>" target="_blank">
View Resume
</a>
</td>

<td class="muted"><?php echo htmlspecialchars($row['status']); ?></td>

<td>
<div class="act">
  <a class="ok" href="backend/career_mark.php?id=<?php echo $row['id']; ?>&status=reviewed&csrf=<?php echo urlencode($csrfToken); ?>">Reviewed</a>
  <a class="ok" href="backend/career_mark.php?id=<?php echo $row['id']; ?>&status=shortlisted&csrf=<?php echo urlencode($csrfToken); ?>">Shortlist</a>
  <a class="danger" href="backend/career_mark.php?id=<?php echo $row['id']; ?>&status=rejected&csrf=<?php echo urlencode($csrfToken); ?>">Reject</a>
  <a class="danger" href="backend/delete_career.php?id=<?php echo $row['id']; ?>&csrf=<?php echo urlencode($csrfToken); ?>">Delete</a>
</div>
</td>

</tr>

  <?php } ?>
<?php } else { ?>
  <tr><td colspan="9" style="text-align:center;padding:20px;">No applications found or database error.</td></tr>
<?php } ?>

</table>

</div>
</body>
</html>