<?php
session_start();
include(__DIR__ . '/includes/db.php');

// Only staff/admin can delete queries
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    header("Location: index.php");
    exit();
}

// Check if query ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: user-queries.php");
    exit();
}

$id = intval($_GET['id']);

// Prepare and execute delete
$stmt = $conn->prepare("DELETE FROM user_queries WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    $_SESSION['message'] = "Query deleted successfully!";
} else {
    $_SESSION['message'] = "Error deleting query!";
}

// Redirect back to user-queries.php
header("Location: user-queries.php");
exit();