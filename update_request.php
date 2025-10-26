<?php
require 'auth_check.php';
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_requests.php');
    exit;
}

$id = $_POST['id'] ?? null;
$reason = trim($_POST['reason'] ?? '');
$travel_date_raw = $_POST['travel_date'] ?? '';
$purpose = trim($_POST['purpose'] ?? '');
$user_id = $_SESSION['user_id'] ?? null;

// Convert travel date to proper SQL format
$travel_date = date('Y-m-d', strtotime($travel_date_raw));

if (empty($id) || empty($reason) || empty($travel_date) || empty($purpose)) {
    echo "<script>alert('Error: Missing required fields.'); window.location='edit_request.php?id=" . urlencode($id) . "';</script>";
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt_tr = $pdo->prepare("
        UPDATE travel_requests 
        SET reason = ?, travel_date = ?, purpose = ?, status = 'Pending' 
        WHERE id = ? AND user_id = ?
    ");
    $stmt_tr->execute([$reason, $travel_date, $purpose, $id, $user_id]);

    $pdo->commit();

    if ($stmt_tr->rowCount() > 0) {
        echo "<script>alert('Travel request #$id updated successfully.'); window.location='view_requests.php';</script>";
    } else {
        echo "<script>alert('Update failed. Request may not exist or belong to you.'); window.location='view_requests.php';</script>";
    }

} catch (PDOException $e) {
    $pdo->rollBack();
    // temporary debug line (remove later)
    die("SQL Error: " . $e->getMessage());
}
?>
