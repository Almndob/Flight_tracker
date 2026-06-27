<?php
$host = 'localhost';
$db = 'flight_tracker';
$user = 'root';
$pass = '';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully"; // For testing connection
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
