<?php
session_start();
include('includes/db.php');

// 🔐 Only staff allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: index.php");
    exit();
}

// ✅ Check required data
if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: manage-accommodation.php");
    exit();
}

$id = intval($_GET['id']); // prevent SQL injection
$status = $_GET['status'];

// 🔒 Only allow safe statuses
$allowed = ['approved', 'rejected', 'pending'];

if (!in_array($status, $allowed)) {
    die("Invalid status");
}

// ✅ Update database
$stmt = $conn->prepare("UPDATE accommodation SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();

// 🔔 OPTIONAL: create notification for user
$userResult = $conn->query("SELECT user_id FROM accommodation WHERE id=$id");
$user = $userResult->fetch_assoc();

if ($user) {
    $user_id = $user['user_id'];

    $title = "Accommodation Updated 🏨";
    $message = "Your accommodation status is now: $status";

    $stmt2 = $conn->prepare("INSERT INTO notifications (user_id, title, message, target_role, is_read) VALUES (?, ?, ?, 'user', 0)");
    $stmt2->bind_param("iss", $user_id, $title, $message);
    $stmt2->execute();
}

// 🔄 Redirect back
header("Location: manage-accommodation.php");
exit();
?>