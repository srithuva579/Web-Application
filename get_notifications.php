<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION['role'])) {
    echo json_encode([]);
    exit();
}

$role = $_SESSION['role'];

/* 🔒 STRICT ROLE FILTER */
$stmt = $conn->prepare("
    SELECT * FROM notifications 
    WHERE target_role = ?
    ORDER BY created_at DESC
");

$stmt->bind_param("s", $role);

$stmt->execute();

$result = $stmt->get_result();

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>