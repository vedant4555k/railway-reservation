<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$message = 'Invalid request.';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $user_id = $_SESSION['user_id'];

    $sql = 'SELECT seats_booked, train_id, status FROM bookings WHERE id = ? AND user_id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $booking_id, $user_id);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();

    if ($booking && $booking['status'] === 'confirmed') {
        $sql = 'UPDATE bookings SET status = "cancelled" WHERE id = ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $booking_id);
        $stmt->execute();

        $sql = 'UPDATE trains SET available_seats = available_seats + ? WHERE id = ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $booking['seats_booked'], $booking['train_id']);
        $stmt->execute();

        $message = 'Booking cancelled successfully and seats restored.';
    } else {
        $message = 'Booking not found or already cancelled.';
    }
}

$_SESSION['message'] = $message;
header('Location: profile.php');
exit();
