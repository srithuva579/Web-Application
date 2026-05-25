<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    exit;
}

if (isset($_POST['booking_id'])) {

    $booking_id = intval($_POST['booking_id']);
    $user_id = $_SESSION['user_id'];

    // update ONLY user's booking
    $stmt = $conn->prepare("UPDATE bookings SET status='Cancelled' WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();

    echo "success";
}
?>