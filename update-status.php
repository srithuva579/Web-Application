<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff','admin'])) {
    header("Location: index.php");
    exit();
}

$booking_id = intval($_GET['booking_id'] ?? 0);

if (!$booking_id) {
    die("Invalid booking ID");
}

// Get booking details
$stmt = $conn->prepare("
    SELECT b.*, t.plan_name, b.user_id
    FROM bookings b
    JOIN trip_plans t ON b.plan_id = t.id
    WHERE b.id=?
");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$booking) {
    die("Booking not found");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Status</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
    margin:0;
    font-family:Poppins;
    color:#fff;

    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    background-size: 400% 400%;
    animation: gradientBG 10s ease infinite;

    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* SAME ANIMATION */
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.box {
    background:rgba(255,255,255,0.05);
    padding:30px;
    border-radius:15px;
    width:350px;
    text-align:center;
}

select {
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:8px;
}

/* BUTTON FIX */
button {
    width: 60%;              /* smaller size */
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 10px;    /* pill shape */
    background:#38bdf8;
    font-weight:600;
    cursor:pointer;

    display: block;
    margin-left: auto;
    margin-right: auto;      /* center horizontally */
}
button:hover {
    background:#0ea5e9;
}

.navbar {
    position: fixed;
    width: 100%;
    top: 0;
    left: 0;
    padding: 15px 0px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.7);
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 1000;
    box-sizing: border-box;
}
.navbar a {
    color:#fff;
    text-decoration:none;
    margin-left:20px;
    white-space: nowrap;
}
.navbar a:hover { color:#38bdf8; }


</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div style="font-weight:600; font-size:18px;">🌍 GlobeTrek</div>
    <div>
        <a href="staff-profile.php">Profile</a>
        <a href="staff-dashboard.php">Dashboard</a>
    </div>
</div>


<div class="box">
    <h3>Update Booking Status</h3>

    <p><b>Plan:</b> <?= $booking['plan_name'] ?></p>

    <form method="POST">

        <select name="status" required>
            <option value="">Select Status</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Not Available</option>
            <option value="Cancelled">Cancelled</option>
        </select>

        <button type="submit" name="update">Update</button>

    </form>
</div>

</body>
</html>

<?php
// HANDLE UPDATE
if (isset($_POST['update'])) {

    $status = $_POST['status'];

    // 1. update booking
    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $booking_id);
    $stmt->execute();
    $stmt->close();

    // 2. notification content
    if ($status == "Approved") {
        $title = "Package Approved 🎉";
        $message = "Your booking for {$booking['plan_name']} is approved.";
        $type = "approved";
    }
    elseif ($status == "Pending") {
        $title = "Package Pending ⏳";
        $message = "Your booking is pending review.";
        $type = "pending";
    }
    elseif ($status == "Rejected") {
        $title = "Package Not Available ❌";
        $message = "Sorry, your package is not available.";
        $type = "rejected";
    }
    else {
        $title = "Booking Cancelled 🚫";
        $message = "Your booking was cancelled.";
        $type = "cancelled";
    }

    // 3. insert notification
    $stmt = $conn->prepare("
        INSERT INTO notifications (user_id, title, message, type, is_read, created_at)
        VALUES (?,?,?,?,0,NOW())
    ");
    $stmt->bind_param("isss", $booking['user_id'], $title, $message, $type);
    $stmt->execute();
    $stmt->close();

    echo "<script>
        alert('Status Updated & Notification Sent!');
        window.location='manage-bookings.php';
    </script>";
}
?>