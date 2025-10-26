<?php
require 'auth_check.php';
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_requests.php');
    exit;
}

// 1. Sanitize and retrieve POST data
$id = $_POST['id'] ?? null;
$employee_id = $_POST['employee_id'] ?? null; // To update employee table if needed
$destination_id = $_POST['destination_id'] ?? null; // To update destination table if needed
$reason = $_POST['reason'] ?? '';
$travel_date = $_POST['travel_date'] ?? '';
$purpose = $_POST['purpose'] ?? '';
$user_id = $_SESSION['user_id'];

if (empty($id) || empty($employee_id) || empty($destination_id) || empty($reason) || empty($travel_date) || empty($purpose)) {
    echo "<script>alert('Error: Missing required fields.'); window.location='edit_request.php?id=" . urlencode($id) . "';</script>";
    exit;
}

try {
    $pdo->beginTransaction();

    // 2. Update Travel Request (Reason and Date)
    $stmt_tr = $pdo->prepare("
        UPDATE travel_requests 
        SET reason = ?, travel_date = ?, status = 'Pending' 
        WHERE id = ? AND user_id = ? AND status = 'Pending'
    ");
    $stmt_tr->execute([$reason, $travel_date, $id, $user_id]);

    // 3. Update Destination (Purpose)
    $stmt_d = $pdo->prepare("
        UPDATE destinations 
        SET purpose = ? 
        WHERE id = ?
    ");
    $stmt_d->execute([$purpose, $destination_id]);

    // Commit the transaction
    $pdo->commit();

    // Check if any rows were actually updated (and if the status constraint passed)
    if ($stmt_tr->rowCount() > 0) {
        echo "<script>alert('Travel request #$id updated successfully and reset to Pending.'); window.location='view_requests.php';</script>";
    } else {
        // This handles cases where the request ID or user ID was wrong, or the status was not 'Pending'
        echo "<script>alert(<?php
require 'auth_check.php';
require 'db_connect.php';

// Ensure the script was accessed via a POST request (form submission)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_requests.php');
    exit;
}

// 1. Sanitize and retrieve POST data
$id = $_POST['id'] ?? null;
// We only need fields that are being updated in travel_requests
$reason = $_POST['reason'] ?? '';
$travel_date = $_POST['travel_date'] ?? '';
$purpose = $_POST['purpose'] ?? ''; 
$user_id = $_SESSION['user_id'];

// Minimal validation: check essential fields
if (empty($id) || empty($reason) || empty($travel_date) || empty($purpose)) {
    // Note: Removed employee_id and destination_id from validation check 
    // since they aren't used in the main update query below.
    echo "<script>alert('Error: Missing required fields.'); window.location='edit_request.php?id=" . urlencode($id) . "';</script>";
    exit;
}

try {
    $pdo->beginTransaction();

    // 2. Update Travel Request: Set new data and **explicitly reset status to 'Pending'**
    $stmt_tr = $pdo->prepare("
        UPDATE travel_requests 
        SET reason = ?, travel_date = ?, purpose = ?, status = 'Pending' 
        WHERE id = ? AND user_id = ?
    ");
    // Bind parameters: [reason, travel_date, purpose, id, user_id]
    $stmt_tr->execute([$reason, $travel_date, $purpose, $id, $user_id]);

    // Commit the transaction
    $pdo->commit();

    // 3. Check and Redirect
    if ($stmt_tr->rowCount() > 0) {
        echo "<script>alert('Travel request #$id updated successfully and reset to Pending.'); window.location='view_requests.php';</script>";
    } else {
        // This handles cases where the ID or user_id did not match any record.
        echo "<script>alert('Update failed. Request may not exist or belong to you.'); window.location='view_requests.php';</script>";
    }
    
    exit;

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Update Request Error: " . $e->getMessage());

    // Security fix: Use json_encode for safe JavaScript output
    $errorMessage = "Database error during update. Please check logs.";
    $jsErrorMessage = json_encode($errorMessage);
    echo "<script>alert($jsErrorMessage); window.location='edit_request.php?id=" . urlencode($id) . "';</script>";
    exit;
}
?>'Update failed. Request may not exist or its status is not editable.'); window.location='view_requests.php';</script>";
    }
    
    exit;

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Update Request Error: " . $e->getMessage());
    echo "<script>alert('Database error during update: " . addslashes($e->getMessage()) . "'); window.location='edit_request.php?id=" . urlencode($id) . "';</script>";
    exit;
}
?>