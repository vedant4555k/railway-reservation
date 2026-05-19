<?php
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

$message = '';
if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    $sql = "SELECT seats_booked, train_id, status FROM bookings WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $cancel_id);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();

    if ($booking && $booking['status'] === 'confirmed') {
        $sql = "UPDATE bookings SET status = 'cancelled' WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $cancel_id);
        $stmt->execute();

        $sql = "UPDATE trains SET available_seats = available_seats + ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $booking['seats_booked'], $booking['train_id']);
        $stmt->execute();

        $message = 'Booking cancelled and seats restored.';
    } else {
        $message = 'Booking not found or already cancelled.';
    }
}

$sql = "SELECT b.*, u.name AS user_name, t.train_name, t.source_station, t.destination_station FROM bookings b JOIN users u ON b.user_id = u.id JOIN trains t ON b.train_id = t.id ORDER BY b.created_at DESC";
$bookings = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container brand">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/Indian_Railways_logo.svg/200px-Indian_Railways_logo.svg.png" alt="Logo">
            <div>
                <h1>Booking Management</h1>
                <p>Admin: <?php echo escape($_SESSION['admin_name']); ?></p>
            </div>
        </div>
    </header>
    <nav class="site-nav container">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_trains.php">Trains</a>
        <a href="admin_bookings.php" class="active">Bookings</a>
        <a href="admin_logout.php">Logout</a>
    </nav>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo escape($message); ?></div>
        <?php endif; ?>
        <div class="card">
            <h2>All Bookings</h2>
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Booking Code</th>
                            <th>User</th>
                            <th>Train</th>
                            <th>Route</th>
                            <th>Date</th>
                            <th>Seats</th>
                            <th>Class</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $bookings->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo escape($row['booking_code']); ?></td>
                                <td><?php echo escape($row['user_name']); ?></td>
                                <td><?php echo escape($row['train_name']); ?></td>
                                <td><?php echo escape($row['source_station']); ?> → <?php echo escape($row['destination_station']); ?></td>
                                <td><?php echo escape($row['travel_date']); ?></td>
                                <td><?php echo escape($row['seats_booked']); ?></td>
                                <td><?php echo escape($row['seat_class']); ?></td>
                                <td>₹<?php echo number_format($row['total_amount'], 2); ?></td>
                                <td><span class="badge <?php echo $row['status'] === 'confirmed' ? 'badge-success' : 'badge-danger'; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                <td>
                                    <a href="ticket.php?booking_id=<?php echo escape($row['id']); ?>">View</a>
                                    <?php if ($row['status'] === 'confirmed'): ?>
                                        | <a href="admin_bookings.php?cancel_id=<?php echo escape($row['id']); ?>" onclick="return confirm('Cancel this booking?');">Cancel</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>