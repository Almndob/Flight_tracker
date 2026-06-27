<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$flight_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($flight_id === 0) {
    redirect('flights.php');
}

// جلب بيانات الرحلة
$stmt = $pdo->prepare("
    SELECT f.*, a.name as airline_name, a.logo as airline_logo
    FROM flights f
    JOIN airlines a ON f.airline_id = a.id
    WHERE f.id = ?
");
$stmt->execute([$flight_id]);
$flight = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$flight) {
    redirect('flights.php');
}

// جلب بيانات الحجز إذا موجود
$booking = null;
$user_id = $_SESSION['user_id'];
$booking_stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? AND flight_id = ?");
$booking_stmt->execute([$user_id, $flight_id]);
$booking = $booking_stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Details - <?php echo htmlspecialchars($flight['flight_number']); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/flight_details.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="logo">
                <img src="../img/logo.png" alt="Airport Logo">
                <span>Flight Tracker</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="flights.php">Flights</a></li>
                    <li><a href="#">Airlines</a></li>
                    <li><a href="<?php echo isAdmin() ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="flight-details-main">
        <div class="container">
            <!-- Flight Hero -->
            <div class="flight-hero-card glassmorphism-card">
                <div class="flight-header">
                    <img src="../img/airlines/<?php echo htmlspecialchars($flight['airline_logo']); ?>" alt="<?php echo htmlspecialchars($flight['airline_name']); ?> Logo" class="airline-logo">
                    <h1>Flight <?php echo htmlspecialchars($flight['flight_number']); ?></h1>
                </div>
                <div class="route-line">
                    <div class="airport-code"><?php echo htmlspecialchars($flight['origin']); ?></div>
                    <div class="line"></div>
                    <i data-lucide="plane"></i>
                    <div class="line"></div>
                    <div class="airport-code"><?php echo htmlspecialchars($flight['destination']); ?></div>
                </div>
                <p class="route-full"><?php echo htmlspecialchars($flight['origin']); ?> to <?php echo htmlspecialchars($flight['destination']); ?></p>
            </div>

            <!-- Flight Details -->
            <div class="details-grid">
                <div class="detail-card glassmorphism-card">
                    <h2><i data-lucide="clock"></i> Departure</h2>
                    <p><strong>Time:</strong> <?php echo date('Y-m-d H:i', strtotime($flight['departure_time'])); ?></p>
                    <p><strong>Airport:</strong> <?php echo htmlspecialchars($flight['origin']); ?></p>
                </div>
                <div class="detail-card glassmorphism-card">
                    <h2><i data-lucide="clock"></i> Arrival</h2>
                    <p><strong>Time:</strong> <?php echo date('Y-m-d H:i', strtotime($flight['arrival_time'])); ?></p>
                    <p><strong>Airport:</strong> <?php echo htmlspecialchars($flight['destination']); ?></p>
                </div>
                <div class="detail-card glassmorphism-card">
                    <h2><i data-lucide="info"></i> Flight Info</h2>
                    <p><strong>Airline:</strong> <?php echo htmlspecialchars($flight['airline_name']); ?></p>
                    <p><strong>Gate:</strong> <?php echo htmlspecialchars($flight['gate']); ?></p>
                    <p><strong>Status:</strong> <span class="status-badge <?php echo strtolower(str_replace(' ', '-', $flight['status'])); ?>"><?php echo htmlspecialchars($flight['status']); ?></span></p>
                </div>

                <!-- Booking Section -->
                <?php if ($booking): ?>
                    <div class="detail-card glassmorphism-card your-booking-card">
                        <h2><i data-lucide="bookmark"></i> Your Booking</h2>
                        <p><strong>Booking ID:</strong> <?php echo htmlspecialchars($booking['id']); ?></p>
                        <p><strong>Seat Number:</strong> <?php echo htmlspecialchars($booking['seat_number']); ?></p>
                        <p><strong>Booking Time:</strong> <?php echo date('Y-m-d H:i', strtotime($booking['booking_time'])); ?></p>
                        <form action="cancel_booking.php" method="POST" style="display:inline;">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                            <button type="submit" class="btn btn-secondary btn-sm">Cancel Booking</button>
                        </form>
                        <a href="download_ticket.php?booking_id=<?php echo $booking['id']; ?>" class="btn btn-primary btn-sm" target="_blank">
                            Download Ticket
                        </a>
                    </div>
                <?php else: ?>
                    <div class="detail-card glassmorphism-card your-booking-card">
                        <h2><i data-lucide="credit-card"></i> Book This Flight</h2>
                        <form action="book_flight.php" method="POST">
                            <input type="hidden" name="flight_id" value="<?php echo $flight['id']; ?>">
                            <input type="hidden" name="flight_number" value="<?php echo htmlspecialchars($flight['flight_number']); ?>">

                            <label for="seat_number">Seat Number:</label>
                            <input type="text" name="seat_number" id="seat_number" placeholder="Enter seat number" required>

                            <button type="submit" class="btn btn-accent btn-sm">Book Now</button>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 Flight Tracker. All rights reserved.</p>
            <div class="social-icons">
                <a href="#"><i data-lucide="facebook"></i></a>
                <a href="#"><i data-lucide="twitter"></i></a>
                <a href="#"><i data-lucide="instagram"></i></a>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
