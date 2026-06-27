<!-- notifications.php -->
<?php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch user's notifications
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mark all notifications as read if accessed
$stmt_read = $pdo->prepare("UPDATE notifications SET is_read = TRUE WHERE user_id = ? AND is_read = FALSE");
$stmt_read->execute([$user_id]);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Notifications - Flight Tracker</title>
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
                <a href="#" class="btn btn-accent">Book Now</a>
            </nav>
        </div>
    </header>

    <main class="dashboard-main">
        <div class="container">
            <h1 class="page-title">My Notifications</h1>

            <div class="dashboard-layout">
                <aside class="sidebar glassmorphism-card">
                    <ul>
                        <li><a href="dashboard.php"><i data-lucide="plane"></i> My Flights</a></li>
                        <li><a href="profile.php"><i data-lucide="user"></i> Profile</a></li>
                        <li><a href="notifications.php" class="active"><i data-lucide="bell"></i> Notifications</a></li>
                        <li><a href="../logout.php"><i data-lucide="log-out"></i> Logout</a></li>
                    </ul>
                </aside>

                <section class="content">
                    <div class="content-card glassmorphism-card">
                        <h2>Recent Notifications</h2>
                        <?php if (count($notifications) > 0): ?>
                            <div class="notifications-list">
                                <?php foreach ($notifications as $notification): ?>
                                    <div class="notification-item <?php echo $notification['is_read'] ? 'read' : 'unread'; ?>">
                                        <i data-lucide="bell" class="notification-icon"></i>
                                        <div class="notification-content">
                                            <p><?php echo htmlspecialchars($notification['message']); ?></p>
                                            <span class="notification-time"><?php echo date('Y-m-d H:i', strtotime($notification['created_at'])); ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p>No new notifications.</p>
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