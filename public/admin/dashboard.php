<?php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Fetch statistics
$totalFlights = $pdo->query("SELECT COUNT(*) FROM flights")->fetchColumn();
$activeAirlines = $pdo->query("SELECT COUNT(*) FROM airlines")->fetchColumn();
$registeredUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

// Flights per Airline for chart
$stmt = $pdo->query("SELECT a.name, COUNT(f.id) as flight_count FROM airlines a LEFT JOIN flights f ON a.id = f.airline_id GROUP BY a.name");
$flightsPerAirline = $stmt->fetchAll(PDO::FETCH_ASSOC);

$airlineNames = json_encode(array_column($flightsPerAirline, 'name'));
$flightCounts = json_encode(array_column($flightsPerAirline, 'flight_count'));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Flight Tracker</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body{

         background-image: url('../../img/bg.jpg');
    background-size: cover;  
    background-position: center; 
    background-repeat: no-repeat;
    background-attachment: fixed;
        }
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background-image: url('../../img/bg.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    filter: brightness(0.5); /* يقلل الإضاءة لإظهار النصوص بوضوح */
    z-index: -1; /* خلف كل العناصر */
}

        </style>
    <!-- Chart.js for statistics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <li><a href="dashboard.php">Admin Dashboard</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard-main">
        <div class="container">
            <h1 class="page-title">Admin Dashboard</h1>

            <div class="dashboard-layout">
                <aside class="sidebar glassmorphism-card">
                    <ul>
                        <li><a href="dashboard.php" class="active"><i data-lucide="layout-dashboard"></i> Dashboard</a></li>
                        <li><a href="manage_flights.php"><i data-lucide="plane"></i> Manage Flights</a></li>
                        <li><a href="manage_airlines.php"><i data-lucide="building-2"></i> Manage Airlines</a></li>
                        <li><a href="manage_users.php"><i data-lucide="users"></i> Manage Users</a></li>
                        <li><a href="../logout.php"><i data-lucide="log-out"></i> Logout</a></li>
                    </ul>
                </aside>

                <section class="content">
                    <div class="content-card glassmorphism-card">
                        <h2>Overview</h2>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <h3>Total Flights</h3>
                                <p><?php echo $totalFlights; ?></p>
                            </div>
                            <div class="stat-card">
                                <h3>Active Airlines</h3>
                                <p><?php echo $activeAirlines; ?></p>
                            </div>
                            <div class="stat-card">
                                <h3>Registered Users</h3>
                                <p><?php echo $registeredUsers; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="content-card glassmorphism-card">
                        <h2>Flights per Airline</h2>
                        <canvas id="flightsChart"></canvas>
                    </div>

                    <!-- Add more admin-specific content here -->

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

        const ctx = document.getElementById('flightsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo $airlineNames; ?>,
                datasets: [{
                    label: 'Number of Flights',
                    data: <?php echo $flightCounts; ?>,
                    backgroundColor: [
                        'rgba(0, 120, 215, 0.6)',
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)',
                        'rgba(255, 159, 64, 0.6)'
                    ],
                    borderColor: [
                        'rgba(0, 120, 215, 1)',
                        'rgba(255, 99, 132, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>

