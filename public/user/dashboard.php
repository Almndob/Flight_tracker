<?php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch user's bookings
$stmt = $pdo->prepare("
    SELECT 
        b.id as booking_id, 
        f.id AS flight_id,
        f.flight_number, 
        a.name as airline_name, 
        f.origin, 
        f.destination, 
        f.departure_time, 
        f.arrival_time, 
        f.gate, 
        f.status, 
        b.seat_number
    FROM bookings b
    JOIN flights f ON b.flight_id = f.id
    JOIN airlines a ON f.airline_id = a.id
    WHERE b.user_id = ?
    ORDER BY f.departure_time DESC
");

$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Flight Tracker</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="logo">
                <img src="../../img/logo.png" alt="Airport Logo">
                <span>Flight Tracker</span>
            </div>
            <nav>
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="../flights.php">Flights</a></li>
                    
                    <li><a href="dashboard.php">My Dashboard</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
                <a href="../book_flight.php" class="btn btn-accent">Book Now</a>
            </nav>
        </div>
    </header>

    <main class="dashboard-main">
        <div class="container">
            <h1 class="page-title">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>

            <div class="dashboard-layout">
                <aside class="sidebar glassmorphism-card">
                    <ul>
                        <li><a href="dashboard.php" class="active"><i data-lucide="plane"></i> My Flights</a></li>
                        <li><a href="profile.php"><i data-lucide="user"></i> Profile</a></li>
                        <li><a href="notifications.php"><i data-lucide="bell"></i> Notifications</a></li>
                        <li><a href="../logout.php"><i data-lucide="log-out"></i> Logout</a></li>
                    </ul>
                </aside>

                <section class="content">
                    <div class="content-card glassmorphism-card">
                        <h2>My Booked Flights</h2>
                        <?php if (count($bookings) > 0): ?>
                            <div class="bookings-grid">
                                <?php foreach ($bookings as $booking): ?>
                                    <div class="booking-card">
                                        <div class="card-header">
                                            <img src="../../img/airlines/<?php echo htmlspecialchars($booking['airline_name']); ?>.png" alt="<?php echo htmlspecialchars($booking['airline_name']); ?> Logo" class="airline-logo">
                                            <h3><?php echo htmlspecialchars($booking['flight_number']); ?></h3>
                                        </div>
                                        <p><strong>Airline:</strong> <?php echo htmlspecialchars($booking['airline_name']); ?></p>
                                        <p><strong>Route:</strong> <?php echo htmlspecialchars($booking['origin']); ?> &rarr; <?php echo htmlspecialchars($booking['destination']); ?></p>
                                        <p><strong>Departure:</strong> <?php echo date('Y-m-d H:i', strtotime($booking['departure_time'])); ?></p>
                                        <p><strong>Arrival:</strong> <?php echo date('Y-m-d H:i', strtotime($booking['arrival_time'])); ?></p>
                                        <p><strong>Gate:</strong> <?php echo htmlspecialchars($booking['gate']); ?></p>
                                        <p><strong>Seat:</strong> <?php echo htmlspecialchars($booking['seat_number']); ?></p>
                                        <p><strong>Status:</strong> <span class="status-badge <?php echo strtolower(str_replace(' ', '-', $booking['status'])); ?>"><?php echo htmlspecialchars($booking['status']); ?></span></p>
                                        <a href="../flight_details.php?id=<?php echo $booking['flight_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p>You have no upcoming flights booked.</p>
                            <a href="../flights.php" class="btn btn-primary">Browse Flights</a>
                        <?php endif; ?>
                    </div>
                </section>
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