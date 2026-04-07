<?php
$host = "127.0.0.1";
$db_user = "root";
$db_pass = "";
$db_name = "cyber_detect";
$port = "3307"; // Updated to 3307 per your requirement

try {
    // Explicitly connecting using the new port
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Helpful error message if connection fails
    die("CRITICAL DATABASE ERROR: Check if XAMPP MySQL is started on port $port. <br>Error: " . $e->getMessage());
}
?>