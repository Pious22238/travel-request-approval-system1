<?php
require 'auth_check.php';
require 'db_connect.php';

// Fetch all travel requests for the current user
$stmt = $pdo->prepare("
    SELECT tr.id, e.full_name, d.destination_name, tr.reason, tr.travel_date, tr.status
    FROM travel_requests tr
    LEFT JOIN employees e ON tr.employee_id = e.id
    LEFT JOIN destinations d ON tr.destination_id = d.id
    WHERE tr.user_id = ? 
    ORDER BY tr.id DESC
");
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Travel Requests</title>
<link rel="stylesheet" href="style.css">
<style>
    body { background-color:#eaf1fa; font-family:Arial,sans-serif; }
    .container { width:90%; margin:30px auto; background:white; border-radius:12px; padding:25px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }

    /* === LOGOUT BUTTON STYLES === */
    #header-controls {
        width: 90%; 
        margin: 10px auto 0 auto; 
        text-align: right; 
    }
    .logout-btn {
        background: #6c757d; 
        padding: 8px 15px;
        border-radius: 5px;
        color: white;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
    }
    .logout-btn:hover {
        background: #5a6268;
    }
    /* === END LOGOUT BUTTON STYLES === */

    /* Existing Styles */
    #filter-controls { margin-bottom: 20px; display: flex; gap: 15px; }
    #searchInput, #statusFilter { padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
    #searchInput { width: 300px; }
    table { width:100%; border-collapse:collapse; margin-top:10px; }
    th, td { padding:12px; border-bottom:1px solid #ccc; text-align:left; }
    th { background:#004aad; color:white; }
    a.btn {
        text-decoration:none; padding:6px 10px; border-radius:5px; color:white; font-size:13px;
        margin: 2px;
        display: inline-block;
    }
    .edit { background:#28a745; }
    .delete { background:#dc3545; }
    .preview { background:#007bff; }
    /* Styles for Approve/Reject */
    .approve { background: #17a2b8; }
    .reject { background: #ffc107; color: #333; }
</style>
</head>
<body>

<div id="header-controls">
    <a href="logout.php" class="logout-btn">Logout</a>
</div>
<div class="container">
    <h2>My Travel Requests</h2>

    <div id="filter-controls">
        <input type="text" id="searchInput" placeholder="Search by Employee or Destination...">

        <select id="statusFilter">
            <option value="all">Filter by Status (All)</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
            </select>
    </div>
    <table id="travelRequestsTable"> <thead>
            <tr>
                <th>ID</th>
                <th>Employee</th>
                <th>Destination</th>
                <th>Reason</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody> <?php foreach ($requests as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['destination_name']) ?></td>
            <td><?= htmlspecialchars($r['reason']) ?></td>
            <td><?= $r['travel_date'] ?></td>
            <td><?= $r['status'] ?></td>
            <td>
                <a class="btn preview" href="preview_request.php?id=<?= $r['id'] ?>">Preview</a>

                <?php if ($r['status'] == 'Pending'): ?>
                    <a class="btn approve" href="approve_request.php?id=<?= $r['id'] ?>" onclick="return confirm('Approve this request?');">Approve</a>
                    <a class="btn reject" href="reject_request.php?id=<?= $r['id'] ?>" onclick="return confirm('Reject this request?');">Reject</a>
                    
                    <a class="btn edit" href="edit_request.php?id=<?= $r['id'] ?>">Edit</a>
                    <a class="btn delete" href="delete_request.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete this request?');">Delete</a>
                <?php elseif ($r['status'] == 'Approved' || $r['status'] == 'Rejected'): ?>
                    <a class="btn reject" href="set_to_pending.php?id=<?= $r['id'] ?>" onclick="return confirm('Change status to Pending to allow editing/re-review?');">Set Pending</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    // Get the input and select elements, and the table body rows
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.querySelector('#travelRequestsTable tbody');
    const trs = tableBody.getElementsByTagName('tr');

    // Define the column indices for filtering (starting from 0)
    const EMPLOYEE_COL = 1;      
    const DESTINATION_COL = 2;   
    const STATUS_COL = 5;        

    function applyFilters() {
        const filterText = searchInput.value.toUpperCase();
        const selectedStatus = statusFilter.value;

        for (let i = 0; i < trs.length; i++) {
            const row = trs[i];
            const cells = row.getElementsByTagName('td');

            if (!cells.length) continue; 

            // 1. Check Search Filter (Employee or Destination)
            const employeeName = cells[EMPLOYEE_COL].textContent.toUpperCase();
            const destination = cells[DESTINATION_COL].textContent.toUpperCase();
            
            let searchMatch = false;
            if (employeeName.includes(filterText) || destination.includes(filterText)) {
                searchMatch = true;
            }

            // 2. Check Status Filter (Using .toUpperCase() for robust case-insensitive check)
            const rowStatus = cells[STATUS_COL].textContent.toUpperCase();
            let statusMatch = (selectedStatus.toUpperCase() === 'ALL' || rowStatus === selectedStatus.toUpperCase());

            // Show row only if BOTH filters match
            if (searchMatch && statusMatch) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        }
    }

    // Attach the filter function to the input and select change events for live updating
    searchInput.addEventListener('keyup', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
</script>
</body>
</html>