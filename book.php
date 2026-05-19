<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$train_id = intval($_GET['train_id'] ?? 0);
$travel_date = $_GET['date'] ?? '';
$message = '';

if (!$train_id || !$travel_date) {
    header('Location: index.php');
    exit();
}

$sql = 'SELECT * FROM trains WHERE id = ? AND travel_date = ?';
$stmt = $conn->prepare($sql);
$stmt->bind_param('is', $train_id, $travel_date);
$stmt->execute();
$train = $stmt->get_result()->fetch_assoc();

if (!$train) {
    $message = 'Train details not found for the selected route and date.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seat_class = $_POST['seat_class'] ?? 'Sleeper';
    $seats = intval($_POST['seats'] ?? 1);
    $passenger_name = trim($_POST['passenger_name'] ?? '');
    $passenger_age = intval($_POST['passenger_age'] ?? 0);
    $passenger_gender = $_POST['passenger_gender'] ?? 'Male';

    if (!$train) {
        $message = 'Unable to load train information.';
    } elseif ($seats < 1 || $seats > 10) {
        $message = 'Please select between 1 and 10 seats.';
    } elseif ($seats > $train['available_seats']) {
        $message = 'Not enough seats available.';
    } elseif ($passenger_name === '' || $passenger_age <= 0) {
        $message = 'Please enter valid passenger details.';
    } else {
        $total_amount = $train['price'] * $seats;
        $booking_code = 'BRG' . strtoupper(uniqid());
        $user_id = $_SESSION['user_id'];

        $sql = 'INSERT INTO bookings (booking_code, user_id, train_id, travel_date, seat_class, seats_booked, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('siissid', $booking_code, $user_id, $train_id, $travel_date, $seat_class, $seats, $total_amount);

        if ($stmt->execute()) {
            $booking_id = $conn->insert_id;
            $sql2 = 'INSERT INTO passengers (booking_id, passenger_name, passenger_age, passenger_gender) VALUES (?, ?, ?, ?)';
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param('isis', $booking_id, $passenger_name, $passenger_age, $passenger_gender);
            $stmt2->execute();

            $sql3 = 'UPDATE trains SET available_seats = available_seats - ? WHERE id = ?';
            $stmt3 = $conn->prepare($sql3);
            $stmt3->bind_param('ii', $seats, $train_id);
            $stmt3->execute();

            header('Location: ticket.php?booking_id=' . $booking_id);
            exit();
        }

        $message = 'Booking failed. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ticket - Railway Reservation</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container brand">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/Indian_Railways_logo.svg/200px-Indian_Railways_logo.svg.png" alt="Logo">
            <div>
                <h1>Book Ticket</h1>
                <p>Complete your reservation securely.</p>
            </div>
        </div>
    </header>
    <nav class="site-nav container">
        <a href="index.php">Home</a>
        <a href="profile.php">My Bookings</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-error"><?php echo escape($message); ?></div>
        <?php endif; ?>
        <?php if ($train): ?>
            <div class="card">
                <div class="grid grid-2">
                    <div>
                        <h2><?php echo escape($train['train_name']); ?></h2>
                        <p><strong>Train Number:</strong> <?php echo escape($train['train_number']); ?></p>
                        <p><?php echo escape($train['source_station']); ?> → <?php echo escape($train['destination_station']); ?></p>
                        <p><strong>Date:</strong> <?php echo escape($train['travel_date']); ?></p>
                    </div>
                    <div>
                        <p><strong>Departure:</strong> <?php echo escape($train['departure_time']); ?></p>
                        <p><strong>Arrival:</strong> <?php echo escape($train['arrival_time']); ?></p>
                        <p><strong>Available Seats:</strong> <?php echo escape($train['available_seats']); ?></p>
                        <p><strong>Fare:</strong> ₹<?php echo number_format($train['price'], 2); ?></p>
                        <p><span class="badge <?php echo $train['status'] === 'available' ? 'badge-success' : ($train['status'] === 'delayed' ? 'badge-warning' : 'badge-danger'); ?>"><?php echo ucfirst($train['status']); ?></span></p>
                    </div>
                </div>
            </div>

            <?php if ($train['status'] === 'available' && $train['available_seats'] > 0): ?>
                <div class="card">
                    <h2>Passenger & Booking Details</h2>
                    <form method="POST" action="book.php?train_id=<?php echo escape($train_id); ?>&date=<?php echo escape($travel_date); ?>">
                        <div class="grid grid-2">
                            <div>
                                <label for="seat_class">Class</label>
                                <select id="seat_class" name="seat_class" required>
                                    <option value="Sleeper">Sleeper</option>
                                    <option value="AC">AC</option>
                                    <option value="General">General</option>
                                </select>
                            </div>
                            <div>
                                <label for="seats">Seats</label>
                                <input type="number" id="seats" name="seats" min="1" max="<?php echo escape($train['available_seats']); ?>" value="1" required>
                            </div>
                        </div>

                        <div class="card" style="background:#f8fafc;">
                            <h3>Passenger Information</h3>
                            <label for="passenger_name">Name</label>
                            <input type="text" id="passenger_name" name="passenger_name" required>

                            <label for="passenger_age">Age</label>
                            <input type="number" id="passenger_age" name="passenger_age" min="1" required>

                            <label for="passenger_gender">Gender</label>
                            <select id="passenger_gender" name="passenger_gender" required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <button type="submit">Confirm Booking</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="alert alert-error">This train is not available for booking at the moment.</div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <footer class="footer">Railway Reservation System • Book your journey with confidence</footer>
</body>
</html>
