<?php

function sendNotification($conn, $title, $message, $roles, $type) {

    foreach ($roles as $role) {

        $dedup_key = md5($title . $message . $role . $type);

        $stmt = $conn->prepare("
            INSERT INTO notifications 
            (title, message, target_role, type, user_id, is_read, created_at, dedup_key)
            VALUES (?, ?, ?, ?, NULL, 0, NOW(), ?)
        ");

        $stmt->bind_param("sssss", $title, $message, $role, $type, $dedup_key);

        // IMPORTANT: ignore duplicates safely
        $stmt->execute();

        $stmt->close();
    }


}
?>