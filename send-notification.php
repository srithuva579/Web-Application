<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff','admin'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $booking_id = intval($_POST['booking_id']);
    $status = $_POST['status'];

    // Get booking details
    $stmt = $conn->prepare("SELECT b.user_id, t.plan_name 
                            FROM bookings b 
                            JOIN trip_plans t ON b.plan_id = t.id 
                            WHERE b.id=?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$data) {
        die("Booking not found");
    }

    $user_id = $data['user_id'];
    $plan_name = $data['plan_name'];

    // 1. Update booking status
    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $booking_id);
    $stmt->execute();
    $stmt->close();

    // 2. Create notification message
    if ($status == "Approved") {
        $title = "Package Approved 🎉";
        $message = "Your booking for '$plan_name' has been approved.";
        $type = "approved";
    }
    elseif ($status == "Pending") {
        $title = "Package Pending ⏳";
        $message = "Your booking for '$plan_name' is pending review.";
        $type = "pending";
    }
    elseif ($status == "Rejected") {
        $title = "Package Not Available ❌";
        $message = "Sorry, '$plan_name' is not available.";
        $type = "rejected";
    }
    else {
        $title = "Booking Cancelled 🚫";
        $message = "Your booking for '$plan_name' has been cancelled.";
        $type = "cancelled";
    }

    // 3. Insert notification
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, title, message, type, is_read, created_at) 
                            VALUES (?,?,?,?,0,NOW())");
    $stmt->bind_param("isss", $user_id, $title, $message, $type);
    $stmt->execute();
    $stmt->close();

    header("Location: manage-bookings.php");
    exit();
}
?>