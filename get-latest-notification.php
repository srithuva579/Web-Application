<?php
session_start();
include('includes/db.php');

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["data"=>null,"count"=>0]);
    exit();
}

$user_id = $_SESSION['user_id'];

/* 🔔 LATEST */
$stmt = $conn->prepare("
    SELECT * FROM notifications
    WHERE target_role = 'user'
    AND user_id = ?
    ORDER BY id DESC
    LIMIT 1
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

/* 🔢 COUNT */
$countStmt = $conn->prepare("
    SELECT COUNT(*) as total
    FROM notifications
    WHERE target_role = 'user'
    AND user_id = ?
    AND is_read = 0
");

$countStmt->bind_param("i", $user_id);
$countStmt->execute();
$count = $countStmt->get_result()->fetch_assoc()['total'];

echo json_encode([
    "data" => $data,
    "count" => $count
]);
?>