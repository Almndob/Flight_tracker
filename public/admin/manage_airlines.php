<?php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// Handle Add/Edit Airline
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $airline_id = $_POST['airline_id'] ?? null;

    // Handle logo upload
    $logo_name = null;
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
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        } else {
            $error = "File is not an image.";
        }
    }

    if (empty($error)) {
        if ($airline_id) {
            // Update airline
            $sql = "UPDATE airlines SET name=?";
            $params = [$name];
            if ($logo_name) {
                $sql .= ", logo=?";
                $params[] = $logo_name;
            }
            $sql .= " WHERE id=?";
            $params[] = $airline_id;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $message = "Airline updated successfully.";
        } else {
            // Add new airline
            $sql = "INSERT INTO airlines (name, logo) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $logo_name]);
            $message = "Airline added successfully.";
        }
    }
}

// Handle Delete Airline
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $airline_id = (int)$_GET['id'];
    try {
        // First, check if there are any flights associated with this airline
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM flights WHERE airline_id = ?");
        $stmt_check->execute([$airline_id]);
        if ($stmt_check->fetchColumn() > 0) {
            $error = "Cannot delete airline with associated flights. Please delete flights first.";
        } else {
            $stmt = $pdo->prepare("DELETE FROM airlines WHERE id = ?");
            $stmt->execute([$airline_id]);
            $message = "Airline deleted successfully.";
        }
    } catch (PDOException $e) {
        $error = "Error deleting airline: " . $e->getMessage();
    }
}

// Fetch all airlines
$airlines_stmt = $pdo->query("SELECT * FROM airlines ORDER BY name");
$airlines = $airlines_stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Airlines - Admin Dashboard</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <style>
   
.admin-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.admin-form .form-group {
    display: flex;
    flex-direction: column;
}

.admin-form label {
    font-weight: 500;
    margin-bottom: 5px;
    color: #444;
}

.admin-form input[type="text"],
.admin-form input[type="file"],
.admin-form select {
    padding: 12px 15px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 1rem;
    transition: border-color 0.3s, box-shadow 0.3s;
}

.admin-form input:focus,
.admin-form select:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    outline: none;
}

.admin-form button {
    padding: 12px 20px;
    font-size: 1rem;
    border: none;
    border-radius: 10px;
    background-color: #007bff;
    color: #fff;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
    align-self: flex-start;
}

.admin-form button:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .content-card.glassmorphism-card {
        max-width: 100%;
        padding: 20px;
    }

    .admin-form button {
        width: 100%;
        text-align: center;
    }
}

    </style>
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
            <h1 class="page-title">Manage Airlines</h1>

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
                        <h2>Add New Airline</h2>
                        <form action="manage_airlines.php" method="POST" class="admin-form" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="name">Airline Name</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="logo">Airline Logo</label>
                                <input type="file" id="logo" name="logo" accept="image/*">
                            </div>
                            <button type="submit" class="btn btn-primary">Add Airline</button>
                        </form>
                    </div>

                    <div class="content-card glassmorphism-card" style="margin-top: 30px;">
                        <h2>All Airlines</h2>
                        <div class="admin-table-container">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Logo</th>
                                        <th>Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($airlines as $airline): ?>
                                        <tr>
                                            <td data-label="ID"><?php echo $airline['id']; ?></td>
                                            <td data-label="Logo">
                                                <?php if ($airline['logo']): ?>
                                                    <img src="../../img/airlines/<?php echo htmlspecialchars($airline['logo']); ?>" alt="<?php echo htmlspecialchars($airline['name']); ?> Logo" style="height: 30px;">
                                                <?php else: ?>
                                                    N/A
                                                <?php endif; ?>
                                            </td>
                                            <td data-label="Name"><?php echo htmlspecialchars($airline['name']); ?></td>
                                            <td data-label="Actions" class="action-buttons">
                                                <a href="edit_airline.php?id=<?php echo $airline['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                                <a href="manage_airlines.php?action=delete&id=<?php echo $airline['id']; ?>" class="btn btn-primary btn-sm" onclick="return confirm('Are you sure you want to delete this airline?');">Delete</a>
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

