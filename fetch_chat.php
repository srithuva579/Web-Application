<?php
// fetch_chat.php
session_start();
include('includes/db.php');

// Only staff or admin can access
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Fetch all messages with replies
$sql = "SELECT id, name, email, message, reply, created_at FROM user_queries ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

$chats = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Format date nicely
        $row['created_at'] = date('d M Y, h:i A', strtotime($row['created_at']));
        $chats[] = $row;
    }
}

// Send JSON response
header('Content-Type: application/json');
echo json_encode($chats);
exit();
?>