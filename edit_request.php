<?php
require 'auth_check.php';
require 'db_connect.php';

// 1. Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Error: No request ID provided.'); window.location='view_requests.php';</script>";
    exit;
}

$id = $_GET['id'];

// 2. Fetch the request details, including employee and destination data
try {
    $stmt = $pdo->prepare("
        SELECT 
            tr.id, tr.reason, tr.travel_date, tr.status, tr.employee_id, tr.destination_id,
            e.full_name, e.department, e.email,
            d.destination_name, d.country, d.purpose
        FROM travel_requests tr
        JOIN employees e ON tr.employee_id = e.id
        JOIN destinations d ON tr.destination_id = d.id
        WHERE tr.id = ? AND tr.user_id = ?
    ");
    $stmt->execute([$id, $_SESSION['user_id']]); 
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo "<script>alert('Error: Request not found or you do not have permission.'); window.location='view_requests.php';</script>";
        exit;
    }
    
    // Check if status is editable (only 'Pending' can be edited)
    if ($row['status'] !== 'Pending') {
        echo "<script>alert('This request cannot be edited as its status is " . htmlspecialchars($row['status']) . ".'); window.location='view_requests.php';</script>";
        exit;
    }

} catch (PDOException $e) {
    error_log("Edit Request Error: " . $e->getMessage());
    echo "<script>alert('Database error while fetching request.'); window.location='view_requests.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Travel Request | Travel System</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        body {
            background-color: #eaf1fa;
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 500px;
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
            color: #004aad;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            margin-top: 25px;
            text-align: center;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }
        input:not([type="hidden"]), textarea {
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
        .btn-success {
            background-color: #28a745; 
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
        .btn-success:hover {
            background-color: #1e7e34;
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
        .read-only {
            background-color: #f0f0f0;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Travel Request #<?= htmlspecialchars($row['id']) ?></h2>
        
        <form method="POST" action="update_request.php">
            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">
            <input type="hidden" name="employee_id" value="<?= htmlspecialchars($row['employee_id']) ?>">
            <input type="hidden" name="destination_id" value="<?= htmlspecialchars($row['destination_id']) ?>">

            <h3>Employee Information (Read-Only)</h3>
            <label>Full Name:</label>
            <input type="text" value="<?= htmlspecialchars($row['full_name']) ?>" class="read-only" readonly>

            <label>Department:</label>
            <input type="text" value="<?= htmlspecialchars($row['department']) ?>" class="read-only" readonly>
            
            <label>Email:</label>
            <input type="email" value="<?= htmlspecialchars($row['email']) ?>" class="read-only" readonly>

            <h3>Destination Details (Read-Only)</h3>
            <label>Destination Name:</label>
            <input type="text" value="<?= htmlspecialchars($row['destination_name']) ?>" class="read-only" readonly>

            <label>Country:</label>
            <input type="text" value="<?= htmlspecialchars($row['country']) ?>" class="read-only" readonly>

            <h3>Travel Request Details (Editable)</h3>
            <label>Purpose:</label>
            <textarea name="purpose" required><?= htmlspecialchars($row['purpose']) ?></textarea>
            
            <label>Date of Travel:</label>
            <input type="date" name="travel_date" value="<?= htmlspecialchars($row['travel_date']) ?>" required>

            <label>Reason for Travel:</label>
            <textarea name="reason" required><?= htmlspecialchars($row['reason']) ?></textarea>

            <button type="submit" class="btn-success">Save Changes</button>
        </form>

        <a href="view_requests.php" class="back-link">← Cancel and Go Back</a>
    </div>
</body>
</html>