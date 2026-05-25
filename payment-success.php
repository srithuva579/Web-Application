<?php
include('includes/db.php');

if (!isset($_POST['booking_id'])) {
    header("Location: user-dashboard.php");
    exit();
}

$id = $_POST['booking_id'];

// update payment status
$conn->query("UPDATE accommodation SET payment_status='paid' WHERE id=$id");
?>

<h2>🎉 Payment Successful</h2>
<p>Your booking is confirmed.</p>

<a href="user-dashboard.php">Go Back to Dashboard</a>