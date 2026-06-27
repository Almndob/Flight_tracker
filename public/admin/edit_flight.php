<?php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$flight_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($flight_id === 0) {
    redirect('manage_flights.php');
}

$message = '';
$error = '';

// Fetch flight details
$stmt = $pdo->prepare("SELECT * FROM flights WHERE id = ?");
$stmt->execute([$flight_id]);
$flight = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$flight) {
    redirect('manage_flights.php');
}

// Fetch all airlines for dropdowns
$airlines_stmt = $pdo->query("SELECT id, name FROM airlines ORDER BY name");
$airlines = $airlines_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission for updating flight
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flight_number = $_POST['flight_number'];
    $airline_id = $_POST['airline_id'];
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $gate = $_POST['gate'];
    $status = $_POST['status'];

    try {
        $stmt = $pdo->prepare("UPDATE flights SET flight_number=?, airline_id=?, origin=?, destination=?, departure_time=?, arrival_time=?, gate=?, status=? WHERE id=?");
        $stmt->execute([$flight_number, $airline_id, $origin, $destination, $departure_time, $arrival_time, $gate, $status, $flight_id]);
        $message = "Flight updated successfully.";
        // Refresh flight data after update
        $stmt = $pdo->prepare("SELECT * FROM flights WHERE id = ?");
        $stmt->execute([$flight_id]);
        $flight = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "Error updating flight: " . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Flight - Admin Dashboard</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link rel="stylesheet" href="../../css/admin.css">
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
            <h1 class="page-title">Edit Flight: <?php echo htmlspecialchars($flight['flight_number']); ?></h1>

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
                        <h2>Edit Flight Details</h2>
                        <form action="edit_flight.php?id=<?php echo $flight_id; ?>" method="POST" class="admin-form">
                            <div class="form-group">
                                <label for="flight_number">Flight Number</label>
                                <input type="text" id="flight_number" name="flight_number" value="<?php echo htmlspecialchars($flight['flight_number']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="airline_id">Airline</label>
                                <select id="airline_id" name="airline_id" required>
                                    <?php foreach ($airlines as $airline): ?>
                                        <option value="<?php echo $airline['id']; ?>" <?php echo ($flight['airline_id'] == $airline['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($airline['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="origin">Origin</label>
                                <input type="text" id="origin" name="origin" value="<?php echo htmlspecialchars($flight['origin']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="destination">Destination</label>
                                <input type="text" id="destination" name="destination" value="<?php echo htmlspecialchars($flight['destination']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="departure_time">Departure Time</label>
                                <input type="datetime-local" id="departure_time" name="departure_time" value="<?php echo date('Y-m-d\TH:i', strtotime($flight['departure_time'])); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="arrival_time">Arrival Time</label>
                                <input type="datetime-local" id="arrival_time" name="arrival_time" value="<?php echo date('Y-m-d\TH:i', strtotime($flight['arrival_time'])); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="gate">Gate</label>
                                <input type="text" id="gate" name="gate" value="<?php echo htmlspecialchars($flight['gate']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" required>
                                    <option value="On Time" <?php echo ($flight['status'] == 'On Time') ? 'selected' : ''; ?>>On Time</option>
                                    <option value="Delayed" <?php echo ($flight['status'] == 'Delayed') ? 'selected' : ''; ?>>Delayed</option>
                                    <option value="Departed" <?php echo ($flight['status'] == 'Departed') ? 'selected' : ''; ?>>Departed</option>
                                    <option value="Arrived" <?php echo ($flight['status'] == 'Arrived') ? 'selected' : ''; ?>>Arrived</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Flight</button>
                            <a href="manage_flights.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2023 Flight Tracker. All rights reserved.</p>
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

