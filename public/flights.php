<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// =====================================
// Fetch airlines for filter dropdown
// =====================================
$airlines_stmt = $pdo->query("SELECT id, name FROM airlines ORDER BY name");
$airlines = $airlines_stmt->fetchAll(PDO::FETCH_ASSOC);

// =====================================
// Pagination setup
// =====================================
$limit = 10; // number of flights per page
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// =====================================
// Build query for flights
// =====================================
$sql = "SELECT f.*, a.name AS airline_name, a.logo AS airline_logo 
        FROM flights f 
        JOIN airlines a ON f.airline_id = a.id 
        WHERE 1=1";
$params = [];

// =====================================
// Search & filter
// =====================================
$search_term = $_GET["search"] ?? "";
$filter_airline = $_GET["airline"] ?? "";
$filter_status = $_GET["status"] ?? "";

if (!empty($search_term)) {
    $sql .= " AND (f.flight_number LIKE ? OR f.origin LIKE ? OR f.destination LIKE ?)";
    $params[] = "%{$search_term}%";
    $params[] = "%{$search_term}%";
    $params[] = "%{$search_term}%";
}

if (!empty($filter_airline)) {
    $sql .= " AND a.id = ?";
    $params[] = $filter_airline;
}

if (!empty($filter_status)) {
    $sql .= " AND f.status = ?";
    $params[] = $filter_status;
}

// =====================================
// Sorting & pagination
// =====================================
$sql .= " ORDER BY f.departure_time ASC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;

// =====================================
// Execute query
// =====================================
$stmt = $pdo->prepare($sql);

// Bind all parameters safely
foreach ($params as $i => $param) {
    // PDO uses 1-based index for positional parameters
    $stmt->bindValue($i + 1, $param, is_int($param) ? PDO::PARAM_INT : PDO::PARAM_STR);
}

$stmt->execute();
$flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

// =====================================
// Count total for pagination
// =====================================
$count_sql = "SELECT COUNT(*) 
              FROM flights f 
              JOIN airlines a ON f.airline_id = a.id 
              WHERE 1=1";
$count_params = [];

if (!empty($search_term)) {
    $count_sql .= " AND (f.flight_number LIKE ? OR f.origin LIKE ? OR f.destination LIKE ?)";
    $count_params[] = "%{$search_term}%";
    $count_params[] = "%{$search_term}%";
    $count_params[] = "%{$search_term}%";
}

if (!empty($filter_airline)) {
    $count_sql .= " AND a.id = ?";
    $count_params[] = $filter_airline;
}

if (!empty($filter_status)) {
    $count_sql .= " AND f.status = ?";
    $count_params[] = $filter_status;
}

$total_flights_stmt = $pdo->prepare($count_sql);
$total_flights_stmt->execute($count_params);
$total_flights = $total_flights_stmt->fetchColumn();
$total_pages = ceil($total_flights / $limit);

// =====================================
// (Optional) Output as JSON or HTML below
// =====================================
// Example JSON API response:
// header('Content-Type: application/json');
// echo json_encode([
//     'flights' => $flights,
//     'pagination' => [
//         'current_page' => $page,
//         'total_pages' => $total_pages,
//         'total_flights' => $total_flights
//     ]
// ]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flights Schedule - Flight Tracker</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/flights.css">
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
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?php echo isAdmin() ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>">Dashboard</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
                <a href="flight_details.php" class="btn btn-accent">Book Now</a>
            </nav>
        </div>
    </header>

    <main class="flights-page-main">
        <div class="container">
            <h1 class="page-title">Live Flight Schedule</h1>

            <form method="GET" action="flights.php" class="filter-bar glassmorphism-card">
                <input type="text" name="search" placeholder="Search by flight number / destination..." value="<?php echo htmlspecialchars($search_term); ?>">
                <select name="airline">
                    <option value="">All Airlines</option>
                    <?php foreach ($airlines as $airline): ?>
                        <option value="<?php echo $airline["id"]; ?>" <?php echo ($filter_airline == $airline["id"]) ? "selected" : ""; ?>><?php echo htmlspecialchars($airline["name"]); ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="status">
                    <option value="">All Statuses</option>
                    <option value="On Time" <?php echo ($filter_status == "On Time") ? "selected" : ""; ?>>On Time</option>
                    <option value="Delayed" <?php echo ($filter_status == "Delayed") ? "selected" : ""; ?>>Delayed</option>
                    <option value="Departed" <?php echo ($filter_status == "Departed") ? "selected" : ""; ?>>Departed</option>
                    <option value="Arrived" <?php echo ($filter_status == "Arrived") ? "selected" : ""; ?>>Arrived</option>
                </select>
                <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Search</button>
            </form>

            <div class="flights-table-container glassmorphism-card">
                <table class="flights-table">
                    <thead>
                        <tr>
                            <th>Flight</th>
                            <th>Airline</th>
                            <th>Origin</th>
                            <th>Destination</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Gate</th>
                            <th>Status</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($flights) > 0): ?>
                            <?php foreach ($flights as $flight): ?>
                                <tr>
                                    <td data-label="Flight"><?php echo htmlspecialchars($flight["flight_number"]); ?></td>
                                    <td data-label="Airline"><?php echo htmlspecialchars($flight["airline_name"]); ?></td>
                                    <td data-label="Origin"><?php echo htmlspecialchars($flight["origin"]); ?></td>
                                    <td data-label="Destination"><?php echo htmlspecialchars($flight["destination"]); ?></td>
                                    <td data-label="Departure"><?php echo date("H:i", strtotime($flight["departure_time"])); ?></td>
                                    <td data-label="Arrival"><?php echo date("H:i", strtotime($flight["arrival_time"])); ?></td>
                                    <td data-label="Gate"><?php echo htmlspecialchars($flight["gate"]); ?></td>
                                    <td data-label="Status"><span class="status-badge <?php echo strtolower(str_replace(' ', '-', $flight["status"])); ?>"><?php echo htmlspecialchars($flight["status"]); ?></span></td>
                                    <td data-label="Details"><a href="flight_details.php?id=<?php echo $flight["id"]; ?>">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" style="text-align: center;">No flights found matching your criteria.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo htmlspecialchars($search_term); ?>&airline=<?php echo htmlspecialchars($filter_airline); ?>&status=<?php echo htmlspecialchars($filter_status); ?>" class="btn btn-secondary">&laquo; Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search_term); ?>&airline=<?php echo htmlspecialchars($filter_airline); ?>&status=<?php echo htmlspecialchars($filter_status); ?>" class="btn btn-secondary <?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo htmlspecialchars($search_term); ?>&airline=<?php echo htmlspecialchars($filter_airline); ?>&status=<?php echo htmlspecialchars($filter_status); ?>" class="btn btn-secondary">Next &raquo;</a>
                <?php endif; ?>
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

    <script src="../js/script.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>