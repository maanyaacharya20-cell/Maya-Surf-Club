<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check admin authentication
require_once __DIR__ . '/admin/auth-check.php';
require_once __DIR__ . '/backend/csrf_helper.php';
require_once __DIR__ . '/backend/db.php';

$csrfToken = getCsrfToken();

// Initialize variables with safe defaults only if not provided by backend/db.php
$result = $result ?? false;
$countRow = $countRow ?? ['total' => 0];
$careerResult = $careerResult ?? false;
$DB_CONNECTED = $DB_CONNECTED ?? false;
$conn = $conn ?? null;

// Only query database if connected
if ($DB_CONNECTED && $conn) {
    $sql = "SELECT * FROM bookings LIMIT 100";
    $result = @$conn->query($sql);
    if (!$result) {
        error_log('Admin bookings query failed: ' . $conn->error);
        $result = false;
    }

    $countSql = "SELECT COUNT(*) AS total FROM bookings";
    $countResult = @$conn->query($countSql);
    if ($countResult) {
        $countRow = $countResult->fetch_assoc() ?: ['total' => 0];
    }

    $careerSql = "SELECT * FROM career LIMIT 100";
    $careerResult = @$conn->query($careerSql);
    if (!$careerResult) {
        error_log('Admin career query failed: ' . $conn->error);
        $careerResult = false;
    }
}

// determine which view to show: bookings (default) or career
$view = (isset($_GET['view']) && $_GET['view'] === 'career') ? 'career' : 'bookings';
$db_status = $DB_CONNECTED ? '✅ Connected' : '⚠️ Offline (Demo Mode)';
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
font-family: Arial;
background:#f5f5f5;
margin: 0;
padding: 0;
}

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

h1{
text-align:center;
}

h2{
text-align:center;
color:#0b4f6c;
}

table{
border-collapse: collapse;
width: 90%;
margin:auto;
background:white;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

th,td{
padding:12px;
text-align:center;
}

th{
background:#0b4f6c;
color:white;
}

tr:nth-child(even){
background:#f2f2f2;
}

tr:hover{
background:#ddd;
}

a{
color:red;
text-decoration:none;
font-weight:bold;
}
</style>

</head>

<body>

<!-- Admin Header with Logout -->
<div class="admin-header">
  <h1>Admin Dashboard</h1>
  <div class="admin-header-right">
   
    <a href="?action=logout" class="logout-btn">Logout</a>
  </div>
</div>

<div style="max-width:1100px;margin:18px auto;padding:18px;">
  <h1 style="text-align:center;margin-bottom:6px;display:none;">Admin Dashboard</h1>
  
  <!-- Database Status Indicator -->
  <div style="text-align:center;margin-bottom:18px;padding:12px;background:<?php echo $DB_CONNECTED ? '#e8f5e9' : '#fff3e0'; ?>;border-radius:8px;border-left:4px solid <?php echo $DB_CONNECTED ? '#4caf50' : '#ff9800'; ?>;">
    <span style="font-weight:700;color:<?php echo $DB_CONNECTED ? '#2e7d32' : '#e65100'; ?>;">Database: <?php echo $db_status; ?></span>
  </div>

  <div style="text-align:center;margin-bottom:18px;">
    <a href="admin.php?view=bookings" style="margin-right:12px;padding:8px 12px;border-radius:8px;background:<?php echo $view==='bookings' ? '#0b4f6c' : '#e9eef2'; ?>;color:<?php echo $view==='bookings' ? '#fff':'#0b4f6c'; ?>;text-decoration:none;font-weight:700;">📅 Bookings</a>
    <a href="admin_career.php" style="padding:8px 12px;border-radius:8px;background:<?php echo $view==='career' ? '#0b4f6c' : '#e9eef2'; ?>;color:<?php echo $view==='career' ? '#fff':'#0b4f6c'; ?>;text-decoration:none;font-weight:700;">👤 Career Applications</a>
  </div>

  <?php if ($view === 'bookings') { ?>
    <h2 style="text-align:center;color:#0b4f6c;margin-top:0;">Total Bookings: <?php echo (int)$countRow['total']; ?></h2>
    <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Activity</th>
      <th>Type</th>
      <th>Date</th>
      <th>People</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php if ($result && $result->num_rows > 0) { ?>
      <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
          <td><?php echo htmlspecialchars((string)$row['booking_id']); ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
          <td><?php echo htmlspecialchars($row['phone']); ?></td>
          <td><?php echo htmlspecialchars($row['activity']); ?></td>
          <td><?php echo htmlspecialchars($row['course_type']); ?></td>
          <td><?php echo htmlspecialchars($row['date']); ?></td>
          <td><?php echo htmlspecialchars((string)$row['participants']); ?></td>
          <td style="color: <?php echo ($row['status']==='confirmed') ? 'green' : 'orange'; ?>;font-weight:700;"><?php echo htmlspecialchars($row['status']); ?></td>
          <td>
            <a href="./backend/delete.php?id=<?php echo urlencode((string)$row['booking_id']); ?>&csrf=<?php echo urlencode($csrfToken); ?>" style="color:red;">Delete</a> |
            <a href="./backend/confirm.php?id=<?php echo urlencode((string)$row['booking_id']); ?>&csrf=<?php echo urlencode($csrfToken); ?>" style="color:green;">Confirm</a>
          </td>
        </tr>
      <?php } ?>
    <?php } else { ?>
      <tr><td colspan="10" style="text-align:center;padding:20px;">No bookings found or database error.</td></tr>
    <?php } ?>

    </table>

  <?php } else { /* career view */ ?>

    <h2 style="text-align:center;color:#0b4f6c;margin-top:0;">Career Applications</h2>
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

      <?php if ($careerResult && $careerResult->num_rows > 0) { ?>
        <?php while($row = $careerResult->fetch_assoc()){ ?>
          <tr>
            <td><?php echo htmlspecialchars((string)$row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['role']); ?></td>
            <td style="max-width:260px;white-space:pre-wrap;text-align:left;"><?php echo htmlspecialchars($row['message']); ?></td>
            <td><a href="uploads/<?php echo rawurlencode((string)$row['resume']); ?>" target="_blank">View Resume</a></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td>
              <a href="backend/career_mark.php?id=<?php echo urlencode((string)$row['id']); ?>&status=reviewed&csrf=<?php echo urlencode($csrfToken); ?>">Reviewed</a>
              |
              <a href="backend/career_mark.php?id=<?php echo urlencode((string)$row['id']); ?>&status=shortlisted&csrf=<?php echo urlencode($csrfToken); ?>">Shortlist</a>
              |
              <a href="backend/career_mark.php?id=<?php echo urlencode((string)$row['id']); ?>&status=rejected&csrf=<?php echo urlencode($csrfToken); ?>">Reject</a>
              |
              <a href="backend/delete_career.php?id=<?php echo urlencode((string)$row['id']); ?>&csrf=<?php echo urlencode($csrfToken); ?>" style="color:red;">Delete</a>
            </td>
          </tr>
        <?php } ?>
      <?php } else { ?>
        <tr><td colspan="9" style="text-align:center;padding:20px;">No applications found or database error.</td></tr>
      <?php } ?>

    </table>

  <?php } ?>

</div>

</body>
</html>