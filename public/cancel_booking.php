<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$booking_id = $_POST['booking_id'] ?? null;

if ($booking_id) {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$booking_id, $_SESSION['user_id']]);
    $_SESSION['message'] = "Booking canceled successfully!";
}

redirect('user/dashboard.php');
