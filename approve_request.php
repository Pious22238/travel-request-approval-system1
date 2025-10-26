cat << 'EOF' > approve_request.php
<?php
require 'auth_check.php';
require 'db_connect.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $request_id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("
            UPDATE travel_requests 
            SET status = 'Approved' 
            WHERE id = ?
        ");
        $stmt->execute([$request_id]);
        header('Location: view_requests.php?message=approved');
        exit();
    } catch (PDOException $e) {
        die("Database error: Could not approve request. " . $e->getMessage());
    }
} else {
    header('Location: view_requests.php?error=no_id');
    exit();
}
?>
EOF