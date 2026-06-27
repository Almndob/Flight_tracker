<?php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Fetch user data
$stmt = $pdo->prepare("SELECT full_name, email, passport_number FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    // Should not happen if user is logged in
    session_unset();
    session_destroy();
    redirect('../login.php');
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $passport_number = $_POST['passport_number'];

    // Basic validation
    if (empty($full_name) || empty($email)) {
        $error = "Full Name and Email cannot be empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, passport_number = ? WHERE id = ?");
            $stmt->execute([$full_name, $email, $passport_number, $user_id]);
            $_SESSION['full_name'] = $full_name;
            $_SESSION['email'] = $email;
            $message = "Profile updated successfully!";
            // Refresh user data
            $stmt = $pdo->prepare("SELECT full_name, email, passport_number FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry for unique email
                $error = "This email is already taken.";
            } else {
                $error = "Error updating profile: " . $e->getMessage();
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Flight Tracker</title>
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
            <h1 class="page-title">My Profile</h1>

            <div class="dashboard-layout">
                <aside class="sidebar glassmorphism-card">
                    <ul>
                        <li><a href="dashboard.php"><i data-lucide="plane"></i> My Flights</a></li>
                        <li><a href="profile.php" class="active"><i data-lucide="user"></i> Profile</a></li>
                        <li><a href="notifications.php"><i data-lucide="bell"></i> Notifications</a></li>
                        <li><a href="../logout.php"><i data-lucide="log-out"></i> Logout</a></li>
                    </ul>
                </aside>

                <section class="content">
                    <div class="content-card glassmorphism-card">
                        <h2>Edit Profile Information</h2>
                        <?php if ($message): ?>
                            <div class="success-message" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <?php if ($error): ?>
                            <div class="error-message" style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form action="profile.php" method="POST" class="admin-form">
                            <div class="form-group">
                                <label for="full_name">Full Name</label>
                                <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user["full_name"]); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user["email"]); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="passport_number">Passport Number</label>
                                <input type="text" id="passport_number" name="passport_number" value="<?php echo htmlspecialchars($user["passport_number"]); ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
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