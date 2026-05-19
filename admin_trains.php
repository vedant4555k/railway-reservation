<?php
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $train_number = trim($_POST['train_number']);
    $train_name = trim($_POST['train_name']);
    $source_station = trim($_POST['source_station']);
    $destination_station = trim($_POST['destination_station']);
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $total_seats = intval($_POST['total_seats']);
    $available_seats = intval($_POST['available_seats']);
    $price = floatval($_POST['price']);
    $travel_date = $_POST['travel_date'];
    $status = $_POST['status'];

    if (isset($_POST['train_id']) && intval($_POST['train_id']) > 0) {
        $train_id = intval($_POST['train_id']);
        $sql = "UPDATE trains SET train_number = ?, train_name = ?, source_station = ?, destination_station = ?, departure_time = ?, arrival_time = ?, total_seats = ?, available_seats = ?, price = ?, travel_date = ?, status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssssiiidsi', $train_number, $train_name, $source_station, $destination_station, $departure_time, $arrival_time, $total_seats, $available_seats, $price, $travel_date, $status, $train_id);

        if ($stmt->execute()) {
            $message = 'Train schedule updated successfully.';
        } else {
            $message = 'Update failed: ' . $stmt->error;
        }
    } else {
        $sql = "INSERT INTO trains (train_number, train_name, source_station, destination_station, departure_time, arrival_time, total_seats, available_seats, price, travel_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssssiiidss', $train_number, $train_name, $source_station, $destination_station, $departure_time, $arrival_time, $total_seats, $available_seats, $price, $travel_date, $status);

        if ($stmt->execute()) {
            $message = 'New train added successfully.';
        } else {
            $message = 'Add failed: ' . $stmt->error;
        }
    }
}

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $sql = 'DELETE FROM trains WHERE id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $message = 'Train removed successfully.';
}

$editTrain = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $sql = 'SELECT * FROM trains WHERE id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $edit_id);
    $stmt->execute();
    $editTrain = $stmt->get_result()->fetch_assoc();
}

$sql = 'SELECT * FROM trains ORDER BY travel_date ASC, departure_time ASC';
$trains = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Trains - Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container brand">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/Indian_Railways_logo.svg/200px-Indian_Railways_logo.svg.png" alt="Logo">
            <div>
                <h1>Train Management</h1>
                <p>Admin: <?php echo escape($_SESSION['admin_name']); ?></p>
            </div>
        </div>
    </header>
    <nav class="site-nav container">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_trains.php" class="active">Manage Trains</a>
        <a href="admin_bookings.php">Bookings</a>
        <a href="admin_logout.php">Logout</a>
    </nav>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo escape($message); ?></div>
        <?php endif; ?>
        <div class="card">
            <h2><?php echo $editTrain ? 'Edit Train' : 'Add New Train'; ?></h2>
            <form method="POST" action="admin_trains.php">
                <?php if ($editTrain): ?>
                    <input type="hidden" name="train_id" value="<?php echo escape($editTrain['id']); ?>">
                <?php endif; ?>
                <div class="grid grid-2">
                    <div>
                        <label for="train_number">Train Number</label>
                        <input type="text" id="train_number" name="train_number" required value="<?php echo escape($editTrain['train_number'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="train_name">Train Name</label>
                        <input type="text" id="train_name" name="train_name" required value="<?php echo escape($editTrain['train_name'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="source_station">Source Station</label>
                        <input type="text" id="source_station" name="source_station" required value="<?php echo escape($editTrain['source_station'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="destination_station">Destination Station</label>
                        <input type="text" id="destination_station" name="destination_station" required value="<?php echo escape($editTrain['destination_station'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="departure_time">Departure Time</label>
                        <input type="time" id="departure_time" name="departure_time" required value="<?php echo escape($editTrain['departure_time'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="arrival_time">Arrival Time</label>
                        <input type="time" id="arrival_time" name="arrival_time" required value="<?php echo escape($editTrain['arrival_time'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="travel_date">Travel Date</label>
                        <input type="date" id="travel_date" name="travel_date" required value="<?php echo escape($editTrain['travel_date'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <?php $statusOptions = ['available', 'delayed', 'cancelled']; ?>
                            <?php foreach ($statusOptions as $statusOption): ?>
                                <option value="<?php echo $statusOption; ?>" <?php echo ($editTrain['status'] ?? '') === $statusOption ? 'selected' : ''; ?>><?php echo ucfirst($statusOption); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="grid grid-2">
                    <div>
                        <label for="total_seats">Total Seats</label>
                        <input type="number" id="total_seats" name="total_seats" min="1" required value="<?php echo escape($editTrain['total_seats'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="available_seats">Available Seats</label>
                        <input type="number" id="available_seats" name="available_seats" min="0" required value="<?php echo escape($editTrain['available_seats'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="price">Ticket Price</label>
                        <input type="number" step="0.01" id="price" name="price" min="0" required value="<?php echo escape($editTrain['price'] ?? ''); ?>">
                    </div>
                </div>
                <button type="submit"><?php echo $editTrain ? 'Update Train' : 'Add Train'; ?></button>
            </form>
        </div>

        <div class="card">
            <h2>Train Schedule</h2>
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Number</th>
                            <th>Name</th>
                            <th>Route</th>
                            <th>Date</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Seats</th>
                            <th>Fare</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $trains->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo escape($row['id']); ?></td>
                                <td><?php echo escape($row['train_number']); ?></td>
                                <td><?php echo escape($row['train_name']); ?></td>
                                <td><?php echo escape($row['source_station']); ?> → <?php echo escape($row['destination_station']); ?></td>
                                <td><?php echo escape($row['travel_date']); ?></td>
                                <td><?php echo escape($row['departure_time']); ?></td>
                                <td><?php echo escape($row['arrival_time']); ?></td>
                                <td><?php echo escape($row['available_seats']); ?>/<?php echo escape($row['total_seats']); ?></td>
                                <td>₹<?php echo number_format($row['price'], 2); ?></td>
                                <td><span class="badge <?php echo $row['status'] === 'available' ? 'badge-success' : ($row['status'] === 'delayed' ? 'badge-warning' : 'badge-danger'); ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                <td>
                                    <a href="admin_trains.php?edit_id=<?php echo escape($row['id']); ?>">Edit</a>
                                    |
                                    <a href="admin_trains.php?delete_id=<?php echo escape($row['id']); ?>" onclick="return confirm('Delete this train?');">Delete</a>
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