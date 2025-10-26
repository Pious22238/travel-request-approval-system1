<?php
require_once 'error_handler.php';

$host = 'localhost';
$db   = 'travel_system';
$user = 'root';
$pass = ''; // leave empty if no password in XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    log_error("Database connection failed: " . $e->getMessage());
    die('Database connection failed. Please contact the administrator.');
}
?>
