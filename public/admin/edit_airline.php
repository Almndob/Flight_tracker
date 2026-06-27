<?php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$airline_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($airline_id === 0) {
    redirect('manage_airlines.php');
}

$message = '';
$error = '';

// Fetch airline details
$stmt = $pdo->prepare("SELECT * FROM airlines WHERE id = ?");
$stmt->execute([$airline_id]);
$airline = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$airline) {
    redirect('manage_airlines.php');
}

// Handle form submission for updating airline
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $current_logo = $airline['logo'];

    // Handle logo upload
    $logo_name = $current_logo;
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../../img/airlines/";
        $logo_name = basename($_FILES['logo']['name']);
        $target_file = $target_dir . $logo_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES['logo']['tmp_name']);
        if($check !== false) {
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)) {
                // File uploaded successfully
                // Optionally delete old logo if it exists and is different
                if ($current_logo && $current_logo !== $logo_name && file_exists($target_dir . $current_logo)) {
                    unlink($target_dir . $current_logo);
                }
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        } else {
            $error = "File is not an image.";
        }
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("UPDATE airlines SET name=?, logo=? WHERE id=?");
            $stmt->execute([$name, $logo_name, $airline_id]);
            $message = "Airline updated successfully.";
            // Refresh airline data after update
            $stmt = $pdo->prepare("SELECT * FROM airlines WHERE id = ?");
            $stmt->execute([$airline_id]);
            $airline = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = "Error updating airline: " . $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Airline - Admin Dashboard</title>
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
            <h1 class="page-title">Edit Airline: <?php echo htmlspecialchars($airline['name']); ?></h1>

            <div class="dashboard-layout">
                <aside class="sidebar glassmorphism-card">
                    <ul>
                        <li><a href="dashboard.php"><i data-lucide="layout-dashboard"></i> Dashboard</a></li>
                        <li><a href="manage_flights.php"><i data-lucide="plane"></i> Manage Flights</a></li>
                        <li><a href="manage_airlines.php" class="active"><i data-lucide="building-2"></i> Manage Airlines</a></li>
                        <li><a href="manage_users.php"><i data-lucide="users"></i> Manage Users</a></li>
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
                        <h2>Edit Airline Details</h2>
                        <form action="edit_airline.php?id=<?php echo $airline_id; ?>" method="POST" class="admin-form" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="name">Airline Name</label>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($airline['name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="logo">Current Logo</label>
                                <?php if ($airline['logo']): ?>
                                    <img src="../../img/airlines/<?php echo htmlspecialchars($airline['logo']); ?>" alt="Current Logo" style="height: 50px; display: block; margin-bottom: 10px;">
                                <?php else: ?>
                                    <p>No logo uploaded.</p>
                                <?php endif; ?>
                                <label for="logo">Upload New Logo (optional)</label>
                                <input type="file" id="logo" name="logo" accept="image/*">
                            </div>
                            <button type="submit" class="btn btn-primary">Update Airline</button>
                            <a href="manage_airlines.php" class="btn btn-secondary">Cancel</a>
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

