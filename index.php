<?php
require_once 'config.php';

$source = trim($_GET['source'] ?? '');
$destination = trim($_GET['destination'] ?? '');
$date = $_GET['date'] ?? '';
$searchResults = [];
$error = '';

if ($source && $destination && $date) {
    if (strcasecmp($source, $destination) === 0) {
        $error = 'Source and destination cannot be the same.';
    } else {
        $sql = "SELECT * FROM trains WHERE source_station LIKE ? AND destination_station LIKE ? AND travel_date = ? AND status != 'cancelled' ORDER BY departure_time ASC";
        $stmt = $conn->prepare($sql);
        $sourcePattern = "%$source%";
        $destinationPattern = "%$destination%";
        $stmt->bind_param('sss', $sourcePattern, $destinationPattern, $date);
        $stmt->execute();
        $searchResults = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

$upcomingSql = "SELECT * FROM trains WHERE travel_date >= CURDATE() AND status != 'cancelled' ORDER BY travel_date ASC, departure_time ASC";
$upcomingTrains = $conn->query($upcomingSql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Railway Reservation System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container brand">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/Indian_Railways_logo.svg/200px-Indian_Railways_logo.svg.png" alt="Logo">
            <div>
                <h1>Railway Reservation System</h1>
                <p>Search trains, book tickets, and manage your travel in one place.</p>
            </div>
        </div>
    </header>
    <nav class="site-nav container">
        <a href="index.php" class="active">Home</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profile.php">My Bookings</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
        <a href="admin_login.php">Admin Login</a>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Search Trains</h2>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo escape($error); ?></div>
            <?php endif; ?>
            <form id="searchForm" method="GET" action="index.php">
                <div class="grid grid-3">
                    <div>
                        <label for="source">From</label>
                        <input type="text" id="source" name="source" value="<?php echo escape($source); ?>" required>
                    </div>
                    <div>
                        <label for="destination">To</label>
                        <input type="text" id="destination" name="destination" value="<?php echo escape($destination); ?>" required>
                    </div>
                    <div>
                        <label for="date">Travel Date</label>
                        <input type="date" id="date" name="date" value="<?php echo escape($date); ?>" required>
                    </div>
                </div>
                <div style="margin-top: 1rem;">
                    <button type="submit">Search</button>
                </div>
            </form>
        </div>

        <?php if ($source && $destination && $date): ?>
            <div class="card">
                <h2>Search Results</h2>
                <?php if (!empty($searchResults)): ?>
                    <?php foreach ($searchResults as $row): ?>
                        <div class="card" style="margin-bottom: 1rem;">
                            <div class="grid grid-2">
                                <div>
                                    <h3><?php echo escape($row['train_name']); ?></h3>
                                    <p><strong>Train Number:</strong> <?php echo escape($row['train_number']); ?></p>
                                    <p><?php echo escape($row['source_station']); ?> → <?php echo escape($row['destination_station']); ?></p>
                                    <p><strong>Date:</strong> <?php echo escape($row['travel_date']); ?></p>
                                </div>
                                <div>
                                    <p><strong>Departure:</strong> <?php echo escape($row['departure_time']); ?></p>
                                    <p><strong>Arrival:</strong> <?php echo escape($row['arrival_time']); ?></p>
                                    <p><strong>Fare:</strong> ₹<?php echo number_format($row['price'], 2); ?></p>
                                    <p><strong>Available Seats:</strong> <?php echo escape($row['available_seats']); ?> / <?php echo escape($row['total_seats']); ?></p>
                                </div>
                            </div>
                            <div style="margin-top: 1rem; display:flex; flex-wrap: wrap; gap: 0.75rem; align-items:center; justify-content: space-between;">
                                <span class="badge <?php echo $row['status'] === 'available' ? 'badge-success' : ($row['status'] === 'delayed' ? 'badge-warning' : 'badge-danger'); ?>"><?php echo ucfirst($row['status']); ?></span>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <?php if ($row['status'] === 'available' && $row['available_seats'] > 0): ?>
                                        <a href="book.php?train_id=<?php echo escape($row['id']); ?>&date=<?php echo escape($row['travel_date']); ?>"><button>Book Now</button></a>
                                    <?php else: ?>
                                        <button class="button-secondary" disabled>Not Available</button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span>Please <a href="login.php">login</a> to book</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-error">No trains found for this route and date. Please try a different search.</div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="card">
                <h2>Upcoming Trains</h2>
                <?php if ($upcomingTrains && $upcomingTrains->num_rows > 0): ?>
                    <?php while ($row = $upcomingTrains->fetch_assoc()): ?>
                        <div class="card" style="margin-bottom: 1rem;">
                            <div class="grid grid-2">
                                <div>
                                    <h3><?php echo escape($row['train_name']); ?></h3>
                                    <p><strong>Train Number:</strong> <?php echo escape($row['train_number']); ?></p>
                                    <p><?php echo escape($row['source_station']); ?> → <?php echo escape($row['destination_station']); ?></p>
                                    <p><strong>Date:</strong> <?php echo escape($row['travel_date']); ?></p>
                                </div>
                                <div>
                                    <p><strong>Departure:</strong> <?php echo escape($row['departure_time']); ?></p>
                                    <p><strong>Arrival:</strong> <?php echo escape($row['arrival_time']); ?></p>
                                    <p><strong>Fare:</strong> ₹<?php echo number_format($row['price'], 2); ?></p>
                                </div>
                            </div>
                            <div style="margin-top: 1rem; display:flex; flex-wrap: wrap; gap: 0.75rem; align-items:center; justify-content: space-between;">
                                <span class="badge <?php echo $row['status'] === 'available' ? 'badge-success' : ($row['status'] === 'delayed' ? 'badge-warning' : 'badge-danger'); ?>"><?php echo ucfirst($row['status']); ?></span>
                                <?php if (isset($_SESSION['user_id']) && $row['status'] === 'available' && $row['available_seats'] > 0): ?>
                                    <a href="book.php?train_id=<?php echo escape($row['id']); ?>&date=<?php echo escape($row['travel_date']); ?>"><button>Book Now</button></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-error">No upcoming trains are available right now.</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <footer class="footer">Railway Reservation System • Secure booking made easy</footer>
    <script src="assets/js/app.js"></script>
</body>
</html>
