<?php
session_start();
include('includes/db.php');

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error"]);
    exit();
}

$notification_id = intval($_POST['id']);

$sql = "UPDATE notifications SET is_read = 1 WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $notification_id);

$stmt->execute();

echo json_encode(["status" => "success"]);
?>