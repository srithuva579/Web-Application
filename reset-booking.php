<?php
session_start();
include(__DIR__ . '/includes/db.php');

// Only staff or admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    header("Location: index.php");
    exit();
}

// Check if booking ID is sent
if (!isset($_POST['id']) || empty($_POST['id'])) {
    $_SESSION['message'] = "No booking ID received!";
    header("Location: manage-bookings.php");
    exit();
}

$booking_id = intval($_POST['id']);

// Use prepared statement to safely update
$stmt = $conn->prepare("UPDATE bookings SET status = 'Pending' WHERE id = ?");
$stmt->bind_param("i", $booking_id);

if ($stmt->execute()) {
    $_SESSION['message'] = "Booking #$booking_id has been reset to Pending!";
} else {
    $_SESSION['message'] = "Error resetting booking: " . $stmt->error;
}

$stmt->close();
header("Location: manage-bookings.php");
exit();