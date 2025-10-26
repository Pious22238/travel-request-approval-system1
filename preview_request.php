<?php
require 'auth_check.php';
require 'db_connect.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT tr.*, e.full_name, e.department, e.email, d.destination_name, d.country, d.purpose
    FROM travel_requests tr
    LEFT JOIN employees e ON tr.employee_id = e.id
    LEFT JOIN destinations d ON tr.destination_id = d.id
    WHERE tr.id = ? AND tr.user_id = ?
");
$stmt->execute([$id, $_SESSION['user_id']]);
$request = $stmt->fetch();

if (!$request) {
    die("Request not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Preview Travel Request</title>
<style>
  body { background-color:#eaf1fa; font-family:Arial,sans-serif; }
  .card { width:500px; margin:40px auto; background:white; border-radius:12px; padding:25px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
</style>
</head>
<body>
<div class="card">
  <h2>Travel Request Details</h2>
  <p><b>Employee:</b> <?= htmlspecialchars($request['full_name']) ?> (<?= htmlspecialchars($request['department']) ?>)</p>
  <p><b>Email:</b> <?= htmlspecialchars($request['email']) ?></p>
  <p><b>Destination:</b> <?= htmlspecialchars($request['destination_name']) ?>, <?= htmlspecialchars($request['country']) ?></p>
  <p><b>Purpose:</b> <?= htmlspecialchars($request['purpose']) ?></p>
  <p><b>Reason:</b> <?= htmlspecialchars($request['reason']) ?></p>
  <p><b>Travel Date:</b> <?= htmlspecialchars($request['travel_date']) ?></p>
  <p><b>Status:</b> <?= htmlspecialchars($request['status']) ?></p>
  <a href="view_requests.php">← Back to List</a>
</div>
</body>
</html>
