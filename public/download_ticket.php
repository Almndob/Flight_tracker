<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$booking_id = $_GET['booking_id'] ?? null;

if ($booking_id) {
    $stmt = $pdo->prepare("
        SELECT b.*, f.flight_number, f.origin, f.destination, f.departure_time, f.arrival_time, a.name AS airline_name, a.logo AS airline_logo
        FROM bookings b
        JOIN flights f ON b.flight_id = f.id
        JOIN airlines a ON f.airline_id = a.id
        WHERE b.id = ? AND b.user_id = ?
    ");
    $stmt->execute([$booking_id, $_SESSION['user_id']]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$booking) {
    echo "Booking not found.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Ticket - <?php echo htmlspecialchars($booking['flight_number']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .ticket {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            padding: 30px;
            position: relative;
        }
        .ticket::before, .ticket::after {
            content: "";
            position: absolute;
            width: 20px; height: 20px;
            background: #f4f4f4;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }
        .ticket::before { left: -10px; }
        .ticket::after { right: -10px; }
        .ticket-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .ticket-header img {
            height: 50px;
        }
        .ticket-header h1 {
            font-size: 1.8rem;
            color: #0078D7;
        }
        .ticket-body {
            border-top: 2px dashed #ddd;
            padding-top: 20px;
        }
        .ticket-section {
            margin-bottom: 15px;
        }
        .ticket-section h2 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: #333;
        }
        .ticket-section p {
            margin: 2px 0;
            font-size: 1rem;
            color: #555;
        }
        .print-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #0078D7;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
        }
        @media print {
            .print-btn { display: none; }
            body { background: #fff; }
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="ticket-header">
            <img src="../img/airlines/<?php echo htmlspecialchars($booking['airline_logo']); ?>" alt="<?php echo htmlspecialchars($booking['airline_name']); ?> Logo">
            <h1>Flight <?php echo htmlspecialchars($booking['flight_number']); ?></h1>
        </div>
        <div class="ticket-body">
            <div class="ticket-section">
                <h2>Passenger Info</h2>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                <p><strong>Seat:</strong> <?php echo htmlspecialchars($booking['seat_number']); ?></p>
            </div>
            <div class="ticket-section">
                <h2>Flight Details</h2>
                <p><strong>Airline:</strong> <?php echo htmlspecialchars($booking['airline_name']); ?></p>
                <p><strong>From:</strong> <?php echo htmlspecialchars($booking['origin']); ?></p>
                <p><strong>To:</strong> <?php echo htmlspecialchars($booking['destination']); ?></p>
                <p><strong>Departure:</strong> <?php echo date('Y-m-d H:i', strtotime($booking['departure_time'])); ?></p>
                <p><strong>Arrival:</strong> <?php echo date('Y-m-d H:i', strtotime($booking['arrival_time'])); ?></p>
            </div>
            <div class="ticket-section">
                <h2>Booking Info</h2>
                <p><strong>Booking ID:</strong> <?php echo htmlspecialchars($booking['id']); ?></p>
                <p><strong>Booked At:</strong> <?php echo date('Y-m-d H:i', strtotime($booking['booking_time'])); ?></p>
            </div>
            <a href="#" onclick="window.print();" class="print-btn">Print Ticket</a>
        </div>
    </div>
</body>
</html>
