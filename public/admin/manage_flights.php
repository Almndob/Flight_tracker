<?php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// Handle Add/Edit Flight
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flight_number = $_POST['flight_number'];
    $airline_id = $_POST['airline_id'];
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $gate = $_POST['gate'];
    $status = $_POST['status'];
    $flight_id = $_POST['flight_id'] ?? null;

    if ($flight_id) {
        // Update flight
        $stmt = $pdo->prepare("UPDATE flights SET flight_number=?, airline_id=?, origin=?, destination=?, departure_time=?, arrival_time=?, gate=?, status=? WHERE id=?");
        $stmt->execute([$flight_number, $airline_id, $origin, $destination, $departure_time, $arrival_time, $gate, $status, $flight_id]);
        $message = "Flight updated successfully.";
    } else {
        // Add new flight
        $stmt = $pdo->prepare("INSERT INTO flights (flight_number, airline_id, origin, destination, departure_time, arrival_time, gate, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$flight_number, $airline_id, $origin, $destination, $departure_time, $arrival_time, $gate, $status]);
        $message = "Flight added successfully.";
    }
}

// Handle Delete Flight
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $flight_id = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM flights WHERE id = ?");
        $stmt->execute([$flight_id]);
        $message = "Flight deleted successfully.";
    } catch (PDOException $e) {
        $error = "Error deleting flight: " . $e->getMessage();
    }
}

// Fetch all flights
$flights_stmt = $pdo->query("SELECT f.*, a.name as airline_name FROM flights f JOIN airlines a ON f.airline_id = a.id ORDER BY f.departure_time DESC");
$flights = $flights_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all airlines for dropdowns
$airlines_stmt = $pdo->query("SELECT id, name FROM airlines ORDER BY name");
$airlines = $airlines_stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Flights - Admin Dashboard</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ---------- Form Container ---------- */
.content-card h2 {
    font-size: 1.8rem;
    margin-bottom: 20px;
    color: #007bff;
}

/* ---------- Form Layout ---------- */
.admin-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap; /* يسمح بالتحويل للعمود عند الشاشات الصغيرة */
}

.form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.form-group label {
    margin-bottom: 5px;
    font-weight: 500;
    color: #333;
}

/* ---------- Inputs & Selects ---------- */
.form-group input,
.form-group select {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 1rem;
    transition: border 0.3s, box-shadow 0.3s;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0,123,255,0.5);
}

/* ---------- Submit Button ---------- */
.btn-primary {
    align-self: flex-start;
    padding: 12px 25px;
    background-color: #007bff;
    color: #fff;
    font-size: 1rem;
    font-weight: 500;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-primary:hover {
    background-color: #005bb5;
}

/* ---------- Responsive Design ---------- */
@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
    }
}

    </style>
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
            <h1 class="page-title">Manage Flights</h1>

            <div class="dashboard-layout">
                <aside class="sidebar glassmorphism-card">
                    <ul>
                        <li><a href="dashboard.php"><i data-lucide="layout-dashboard"></i> Dashboard</a></li>
                        <li><a href="manage_flights.php" class="active"><i data-lucide="plane"></i> Manage Flights</a></li>
                        <li><a href="manage_airlines.php"><i data-lucide="building-2"></i> Manage Airlines</a></li>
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
                        <h2>Add New Flight</h2>
                        <form action="manage_flights.php" method="POST" class="admin-form">
                            <div class="form-group">
                                <label for="flight_number">Flight Number</label>
                                <input type="text" id="flight_number" name="flight_number" required>
                            </div>
                            <div class="form-group">
                                <label for="airline_id">Airline</label>
                                <select id="airline_id" name="airline_id" required>
                                    <?php foreach ($airlines as $airline): ?>
                                        <option value="<?php echo $airline['id']; ?>"><?php echo htmlspecialchars($airline['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="origin">Origin</label>
                                <input type="text" id="origin" name="origin" required>
                            </div>
                            <div class="form-group">
                                <label for="destination">Destination</label>
                                <input type="text" id="destination" name="destination" required>
                            </div>
                            <div class="form-group">
                                <label for="departure_time">Departure Time</label>
                                <input type="datetime-local" id="departure_time" name="departure_time" required>
                            </div>
                            <div class="form-group">
                                <label for="arrival_time">Arrival Time</label>
                                <input type="datetime-local" id="arrival_time" name="arrival_time" required>
                            </div>
                            <div class="form-group">
                                <label for="gate">Gate</label>
                                <input type="text" id="gate" name="gate">
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" required>
                                    <option value="On Time">On Time</option>
                                    <option value="Delayed">Delayed</option>
                                    <option value="Departed">Departed</option>
                                    <option value="Arrived">Arrived</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Flight</button>
                        </form>
                    </div>

                    <div class="content-card glassmorphism-card" style="margin-top: 30px;">
                        <h2>All Flights</h2>
                        <div class="admin-table-container">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Flight No.</th>
                                        <th>Airline</th>
                                        <th>Route</th>
                                        <th>Departure</th>
                                        <th>Arrival</th>
                                        <th>Gate</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($flights as $flight): ?>
                                        <tr>
                                            <td data-label="ID"><?php echo $flight['id']; ?></td>
                                            <td data-label="Flight No."><?php echo htmlspecialchars($flight['flight_number']); ?></td>
                                            <td data-label="Airline"><?php echo htmlspecialchars($flight['airline_name']); ?></td>
                                            <td data-label="Route"><?php echo htmlspecialchars($flight['origin']); ?> &rarr; <?php echo htmlspecialchars($flight['destination']); ?></td>
                                            <td data-label="Departure"><?php echo date('Y-m-d H:i', strtotime($flight['departure_time'])); ?></td>
                                            <td data-label="Arrival"><?php echo date('Y-m-d H:i', strtotime($flight['arrival_time'])); ?></td>
                                            <td data-label="Gate"><?php echo htmlspecialchars($flight['gate']); ?></td>
                                            <td data-label="Status"><span class="status-badge <?php echo strtolower(str_replace(' ', '-', $flight['status'])); ?>"><?php echo htmlspecialchars($flight['status']); ?></span></td>
                                            <td data-label="Actions" class="action-buttons">
                                                <a href="edit_flight.php?id=<?php echo $flight['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                                <a href="manage_flights.php?action=delete&id=<?php echo $flight['id']; ?>" class="btn btn-primary btn-sm" onclick="return confirm('Are you sure you want to delete this flight?');">Delete</a>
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

