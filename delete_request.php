<?php
require 'auth_check.php';
require 'db_connect.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM travel_requests WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);

echo "<script>alert('Travel request deleted successfully!'); window.location='view_requests.php';</script>";
