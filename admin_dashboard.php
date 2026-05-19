<?php
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

$sql = 'SELECT COUNT(*) AS total_trains FROM trains';
$result = $conn->query($sql);
$trainCount = $result->fetch_assoc()['total_trains'];

$sql = 'SELECT COUNT(*) AS total_bookings FROM bookings';
$result = $conn->query($sql);
$bookingCount = $result->fetch_assoc()['total_bookings'];

$sql = "SELECT COUNT(*) AS pending_cancellations FROM bookings WHERE status = 'cancelled'";
$result = $conn->query($sql);
$cancelledCount = $result->fetch_assoc()['pending_cancellations'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Railway Reservation</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container brand">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/Indian_Railways_logo.svg/200px-Indian_Railways_logo.svg.png" alt="Logo">
            <div>
                <h1>Admin Dashboard</h1>
                <p>Welcome, <?php echo escape($_SESSION['admin_name']); ?></p>
            </div>
        </div>
    </header>
    <nav class="site-nav container">
        <a href="admin_dashboard.php" class="active">Dashboard</a>
        <a href="admin_trains.php">Manage Trains</a>
        <a href="admin_bookings.php">View Bookings</a>
        <a href="admin_logout.php">Logout</a>
    </nav>
    <div class="container">
        <div class="grid grid-3">
            <div class="card">
                <h3>Total Trains</h3>
                <p style="font-size: 2rem; font-weight: 700; margin-top: 0.75rem;"><?php echo escape($trainCount); ?></p>
            </div>
            <div class="card">
                <h3>Total Bookings</h3>
                <p style="font-size: 2rem; font-weight: 700; margin-top: 0.75rem;"><?php echo escape($bookingCount); ?></p>
            </div>
            <div class="card">
                <h3>Cancelled Bookings</h3>
                <p style="font-size: 2rem; font-weight: 700; margin-top: 0.75rem;"><?php echo escape($cancelledCount); ?></p>
            </div>
        </div>

        <div class="card">
            <h2>Admin Actions</h2>
            <div class="grid grid-2" style="gap: 1rem; margin-top: 1rem;">
                <a class="button-secondary" href="admin_trains.php">Add or Edit Trains</a>
                <a class="button-secondary" href="admin_bookings.php">Review Bookings</a>
            </div>
        </div>
    </div>
    <footer class="footer">Railway Reservation System • Admin panel</footer>
</body>
</html>