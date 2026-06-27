<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Tracker - Saudi Arabia</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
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
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Sign Up</a></li>
                </ul>
                <a href="book_flight.php" class="btn btn-accent">Book Now</a>
            </nav>
        </div>
    </header>

    <section class="hero-section">
        <div class="container">
            <h1>Track Your Flight in Real-Time</h1>
            <p>View live departure and arrival schedules anytime, anywhere.</p>
            <div class="hero-buttons">
                <a href="flights.php" class="btn btn-primary">View Flights</a>
                <a href="login.php" class="btn btn-secondary">Sign In</a>
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <div class="feature-card">
                <i data-lucide="clock"></i>
                <h3>Real-Time Updates</h3>
                <p>Get instant notifications on flight status, delays, and gate changes.</p>
            </div>
            <div class="feature-card">
                <i data-lucide="compass"></i>
                <h3>Easy Navigation</h3>
                <p>Find your flight and airport information with a user-friendly interface.</p>
            </div>
            <div class="feature-card">
                <i data-lucide="plane"></i>
                <h3>Seamless Booking</h3>
                <p>Integrated booking options for a smooth travel planning experience.</p>
            </div>
        </div>
    </section>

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

    <script src="../js/script.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>