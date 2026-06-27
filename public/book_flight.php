<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $flight_id = $_POST['flight_id'] ?? null;
    $seat_number = $_POST['seat_number'] ?? null; // Assuming a simple seat number for now

    if (!$flight_id || !$seat_number) {
        $_SESSION['error'] = "Missing flight or seat information.";
        redirect('flights.php');
    }

    // Check if user already booked this flight
    $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND flight_id = ?");
    $stmt_check->execute([$user_id, $flight_id]);
    if ($stmt_check->fetchColumn() > 0) {
        $_SESSION['error'] = "You have already booked this flight.";
        redirect('flight_details.php?id=' . $flight_id);
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, flight_id, seat_number) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $flight_id, $seat_number]);

        // Add a notification for the user
        $notification_message = "Your booking for flight " . htmlspecialchars($_POST['flight_number']) . " has been confirmed. Seat: " . htmlspecialchars($seat_number) . ".";
        $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $stmt_notif->execute([$user_id, $notification_message]);

        $_SESSION['message'] = "Flight booked successfully!";
        redirect('user/dashboard.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error booking flight: " . $e->getMessage();
        redirect('flight_details.php?id=' . $flight_id);
    }
} else {
    redirect('flights.php');
}
?>
