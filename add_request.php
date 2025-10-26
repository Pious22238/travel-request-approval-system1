<?php
// Ensure this file handles session start and user authentication check
require 'auth_check.php'; 
// Ensure this file establishes the $pdo database connection
require 'db_connect.php'; 

// --- Form Submission Logic ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. CRITICAL CHECK: Ensure user ID is available from the session
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        echo "<script>alert('Error: Authentication failed. Please log in again.'); window.location='login.php';</script>";
        exit;
    }

    $current_user_id = $_SESSION['user_id']; 

    try {
        // Start a transaction for data integrity
        $pdo->beginTransaction();

        // 2. Insert Employee (FIX: Including the mandatory 'user_id')
        $full_name = $_POST['full_name'];
        $department = $_POST['department'];
        $email = $_POST['email'];

        $stmt = $pdo->prepare("
            INSERT INTO employees (full_name, department, email, user_id) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$full_name, $department, $email, $current_user_id]);
        $employee_id = $pdo->lastInsertId();

        // 3. Insert Destination
        $destination_name = $_POST['destination_name'];
        $country = $_POST['country'];
        $purpose = $_POST['purpose'];

        $stmt = $pdo->prepare("INSERT INTO destinations (destination_name, country, purpose) VALUES (?, ?, ?)");
        $stmt->execute([$destination_name, $country, $purpose]);
        $destination_id = $pdo->lastInsertId();

        // 4. Insert Travel Request
        $reason = $_POST['reason'];
        $travel_date = $_POST['travel_date'];

        $stmt = $pdo->prepare("
            INSERT INTO travel_requests (user_id, employee_id, destination_id, reason, travel_date, status)
            VALUES (?, ?, ?, ?, ?, 'Pending')
        ");
        $stmt->execute([$current_user_id, $employee_id, $destination_id, $reason, $travel_date]);

        // Commit the transaction
        $pdo->commit();

        echo "<script>alert('Travel request added successfully! Status: Pending for approval.'); window.location='view_requests.php';</script>";
        exit;

    } catch (PDOException $e) {
        // Rollback the transaction on error
        $pdo->rollBack();
        error_log("Travel Request Error: " . $e->getMessage()); 
        echo "<script>alert('An error occurred. Check server logs for details. Error: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Travel Request | Travel System</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        body {
            background-color: #eaf1fa;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .form-container {
            width: 420px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #003366;
            margin-bottom: 25px;
        }
        h3 {
            text-align: center;
            color: #004aad;
            margin-top: 25px;
            margin-bottom: 15px;
            border-bottom: 2px solid #004aad;
            padding-bottom: 5px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box; 
            font-size: 14px;
        }
        textarea {
            resize: vertical;
        }
        button {
            background-color: #004aad;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 16px;
            margin-top: 20px;
            width: 100%;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #003c8a;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #004aad;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add Travel Request</h2>
        <form method="POST">
            <h3>Employee Information</h3>
            <label>Full Name:</label>
            <input type="text" name="full_name" required>

            <label>Department:</label>
            <input type="text" name="department" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

            <h3>Destination Details</h3>
            <label>Destination Name (City/Location):</label>
            <input type="text" name="destination_name" required>

            <label>Country:</label>
            <input type="text" name="country" required>

            <label>Purpose (Brief description of the trip's goal):</label>
            <textarea name="purpose" required></textarea>

            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
            
            <h3>Travel Request Details</h3>
            <label>Date of Travel:</label>
            <input type="date" name="travel_date" required>

            <label>Reason for Travel (Detailed justification):</label>
            <textarea name="reason" required></textarea>

            <button type="submit">Submit Travel Request</button>
        </form>
        <a href="view_requests.php" class="back-link">← Back to My Travel Requests</a>
    </div>
</body>
</html>