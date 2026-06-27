<?php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// Handle Delete User
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $user_id = (int)$_GET['id'];
    if ($user_id === $_SESSION['user_id']) {
        $error = "You cannot delete your own admin account.";
    } else {
        try {
            // Delete user's bookings first
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE user_id = ?");
            $stmt->execute([$user_id]);
            // Delete user's notifications
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE user_id = ?");
            $stmt->execute([$user_id]);
            // Then delete the user
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'"); // Prevent accidental admin deletion
            $stmt->execute([$user_id]);
            $message = "User deleted successfully.";
        } catch (PDOException $e) {
            $error = "Error deleting user: " . $e->getMessage();
        }
    }
}

// Fetch all users (excluding current admin)
$stmt = $pdo->prepare("SELECT id, full_name, email, role FROM users WHERE id != ? ORDER BY full_name");
$stmt->execute([$_SESSION['user_id']]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Dashboard</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link rel="stylesheet" href="../../css/admin.css">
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
                    <li><a href="#">Airlines</a></li>
                    <li><a href="dashboard.php">Admin Dashboard</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard-main">
        <div class="container">
            <h1 class="page-title">Manage Users</h1>

            <div class="dashboard-layout">
                <aside class="sidebar glassmorphism-card">
                    <ul>
                        <li><a href="dashboard.php"><i data-lucide="layout-dashboard"></i> Dashboard</a></li>
                        <li><a href="manage_flights.php"><i data-lucide="plane"></i> Manage Flights</a></li>
                        <li><a href="manage_airlines.php"><i data-lucide="building-2"></i> Manage Airlines</a></li>
                        <li><a href="manage_users.php" class="active"><i data-lucide="users"></i> Manage Users</a></li>
                        <li><a href="../logout.php"><i data-lucide="log-out"></i> Logout</a></li>
                    </ul>
                </aside>

                <section class="content">
                    <?php if ($message): ?>
                        <div class="success-message" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="error-message" style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <div class="content-card glassmorphism-card">
                        <h2>All Users</h2>
                        <div class="admin-table-container">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td data-label="ID"><?php echo $user['id']; ?></td>
                                            <td data-label="Full Name"><?php echo htmlspecialchars($user['full_name']); ?></td>
                                            <td data-label="Email"><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td data-label="Role"><?php echo htmlspecialchars($user['role']); ?></td>
                                            <td data-label="Actions" class="action-buttons">
                                                <?php if ($user['role'] !== 'admin'): // Prevent deleting other admins directly ?>
                                                    <a href="manage_users.php?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-primary btn-sm" onclick="return confirm('Are you sure you want to delete this user and all associated data?');">Delete</a>
                                                <?php else: ?>
                                                    <span class="status-badge on-time">Admin</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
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

