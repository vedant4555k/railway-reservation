<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

$sql = "SELECT b.*, t.train_name, t.train_number, t.source_station, t.destination_station, t.departure_time, t.arrival_time FROM bookings b JOIN trains t ON b.train_id = t.id WHERE b.user_id = ? ORDER BY b.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Railway Reservation</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container brand">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/Indian_Railways_logo.svg/200px-Indian_Railways_logo.svg.png" alt="Logo">
            <div>
                <h1>My Bookings</h1>
                <p>Welcome back, <?php echo escape($_SESSION['user_name']); ?>.</p>
            </div>
        </div>
    </header>
    <nav class="site-nav container">
        <a href="index.php">Home</a>
        <a href="profile.php" class="active">My Bookings</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, 'success') !== false ? 'alert-success' : 'alert-error'; ?>"><?php echo escape($message); ?></div>
        <?php endif; ?>
        <?php if ($bookings && $bookings->num_rows > 0): ?>
            <?php while ($row = $bookings->fetch_assoc()): ?>
                <div class="card">
                    <div class="grid grid-2">
                        <div>
                            <h3><?php echo escape($row['train_name']); ?></h3>
                            <p><strong>Train:</strong> <?php echo escape($row['train_number']); ?></p>
                            <p><?php echo escape($row['source_station']); ?> → <?php echo escape($row['destination_station']); ?></p>
                            <p><strong>Date:</strong> <?php echo escape($row['travel_date']); ?></p>
                        </div>
                        <div>
                            <p><strong>Departure:</strong> <?php echo escape($row['departure_time']); ?></p>
                            <p><strong>Arrival:</strong> <?php echo escape($row['arrival_time']); ?></p>
                            <p><strong>Seats:</strong> <?php echo escape($row['seats_booked']); ?></p>
                            <p><strong>Total:</strong> ₹<?php echo number_format($row['total_amount'], 2); ?></p>
                            <p><span class="badge <?php echo $row['status'] === 'confirmed' ? 'badge-success' : 'badge-danger'; ?>"><?php echo ucfirst($row['status']); ?></span></p>
                        </div>
                    </div>
                    <div style="margin-top: 1rem; display:flex; flex-wrap: wrap; gap: 1rem; align-items:center; justify-content:flex-end;">
                        <a href="ticket.php?booking_id=<?php echo escape($row['id']); ?>" class="button-secondary">View Ticket</a>
                        <?php if ($row['status'] === 'confirmed'): ?>
                            <form method="POST" action="cancel_booking.php" style="display:inline-block;">
                                <input type="hidden" name="booking_id" value="<?php echo escape($row['id']); ?>">
                                <button type="submit" class="button-secondary" onclick="return confirm('Cancel this booking?');">Cancel Booking</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card text-center">
                <p>You do not have any bookings yet.</p>
                <a href="index.php">Search Trains</a>
            </div>
        <?php endif; ?>
    </div>
    <footer class="footer">Railway Reservation System • Manage your travel history</footer>
</body>
</html>
