<?php
require_once 'config.php';

if (!isset($_GET['booking_id'])) {
    header('Location: profile.php');
    exit();
}

$booking_id = intval($_GET['booking_id']);
$user_id = $_SESSION['user_id'] ?? null;
$is_admin = isset($_SESSION['admin_id']);

$sql = "SELECT b.*, u.name AS user_name, u.email, t.train_name, t.train_number, t.source_station, t.destination_station,
        t.departure_time, t.arrival_time, t.price
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN trains t ON b.train_id = t.id
        WHERE b.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking || (!$is_admin && $booking['user_id'] != $user_id)) {
    header('Location: index.php');
    exit();
}

$sql = "SELECT * FROM passengers WHERE booking_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $booking_id);
$stmt->execute();
$passengers = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket - <?php echo escape($booking['booking_code']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js"></script>
</head>
<body>
    <header class="site-header">
        <div class="container brand">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/Indian_Railways_logo.svg/200px-Indian_Railways_logo.svg.png" alt="Logo">
            <div>
                <h1>Ticket Details</h1>
                <p>Booking ID: <?php echo escape($booking['booking_code']); ?></p>
            </div>
        </div>
    </header>
    <nav class="site-nav container">
        <a href="index.php">Home</a>
        <?php if ($is_admin): ?>
            <a href="admin_dashboard.php">Admin Dashboard</a>
            <a href="admin_logout.php">Admin Logout</a>
        <?php else: ?>
            <a href="profile.php">My Bookings</a>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </nav>
    <div class="container">
        <div class="card">
            <div class="grid grid-2">
                <div>
                    <h2><?php echo escape($booking['train_name']); ?></h2>
                    <p><strong>Train Number:</strong> <?php echo escape($booking['train_number']); ?></p>
                    <p><strong>Route:</strong> <?php echo escape($booking['source_station']); ?> → <?php echo escape($booking['destination_station']); ?></p>
                    <p><strong>Departure:</strong> <?php echo escape($booking['departure_time']); ?></p>
                    <p><strong>Arrival:</strong> <?php echo escape($booking['arrival_time']); ?></p>
                </div>
                <div>
                    <h3>Passenger</h3>
                    <p><strong>Name:</strong> <?php echo escape($booking['user_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo escape($booking['email']); ?></p>
                    <p><strong>Travel Date:</strong> <?php echo escape($booking['travel_date']); ?></p>
                    <p><strong>Class:</strong> <?php echo escape($booking['seat_class']); ?></p>
                    <p><strong>Status:</strong> <span class="badge <?php echo $booking['status'] === 'confirmed' ? 'badge-success' : 'badge-danger'; ?>"><?php echo ucfirst($booking['status']); ?></span></p>
                </div>
            </div>
            <hr style="margin: 1.5rem 0; border-color: #e2e8f0;">
            <div class="grid grid-3">
                <div>
                    <p><strong>Seats Booked:</strong> <?php echo escape($booking['seats_booked']); ?></p>
                    <p><strong>Fare per seat:</strong> ₹<?php echo number_format($booking['price'], 2); ?></p>
                </div>
                <div>
                    <p><strong>Total Fare:</strong> ₹<?php echo number_format($booking['total_amount'], 2); ?></p>
                    <p><strong>Booked on:</strong> <?php echo date('d M Y, H:i', strtotime($booking['created_at'])); ?></p>
                </div>
                <div>
                    <p><strong>Passengers</strong></p>
                    <?php while ($passenger = $passengers->fetch_assoc()): ?>
                        <p><?php echo escape($passenger['passenger_name']); ?>, <?php echo escape($passenger['passenger_age']); ?>, <?php echo escape($passenger['passenger_gender']); ?></p>
                    <?php endwhile; ?>
                </div>
            </div>
            <div style="margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 1rem;">
                <?php if (!$is_admin): ?>
                    <a href="profile.php" class="button-secondary">Back to My Bookings</a>
                <?php else: ?>
                    <a href="admin_bookings.php" class="button-secondary">Back to Bookings</a>
                <?php endif; ?>
                <button type="button" onclick="printTicket()">Print Ticket</button>
            </div>
        </div>
    </div>
    <footer class="footer">Railway Reservation System • Secure booking and ticket management</footer>
</body>
</html>