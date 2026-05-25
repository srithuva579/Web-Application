<?php
session_start();
include(__DIR__ . '/includes/db.php');

// Only staff/admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle form submission
if (isset($_POST['submit'])) {
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($current_password && $new_password && $confirm_password) {
        // Fetch current hashed password
        $sql = "SELECT password FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result && password_verify($current_password, $result['password'])) {
            if ($new_password === $confirm_password) {
                // Hash new password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update = "UPDATE users SET password = ? WHERE id = ?";
                $stmt = $conn->prepare($update);
                $stmt->bind_param("si", $hashed_password, $user_id);
                if ($stmt->execute()) {
                    $message = "Password updated successfully!";
                } else {
                    $message = "Error updating password!";
                }
            } else {
                $message = "New password and confirm password do not match!";
            }
        } else {
            $message = "Current password is incorrect!";
        }
    } else {
        $message = "Please fill all fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Change Password</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #fff;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    background-size: 400% 400%;
    animation: gradientBG 10s ease infinite;
}

.navbar {
    position: fixed;
    width: 100%;
    top:0;
    left:0;
    padding: 20px 0px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.9);
    display: flex;
    justify-content: space-between;
    z-index: 1000;
}
.navbar a { color:#fff; text-decoration:none; margin-left:12px; }
.navbar a:hover { color:#38bdf8; }

.container {
    max-width: 600px;
    margin: 120px auto 0 auto;
    padding: 20px;
    
    display: flex;
    flex-direction: column;
    align-items: center;   /* 👈 THIS is the real center fix */
}

.title {
    text-align: center;
    color: #f9fcfd;
    margin-bottom: 20px;
    width: 100%;
}
.card {
    background: rgba(255,255,255,0.05);
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 15px;

    width: 100%;
    max-width: 380px;   /* 👈 controls input length */
}

input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #38bdf8;
    background: rgba(255,255,255,0.05);
    color: #fff;
    margin-bottom: 15px;
    font-size: 14px;
    box-sizing: border-box;
}

input::placeholder { color: #cbd5e1; }

button.btn {
    width: 100%;
    max-width: 200px;

    margin: 0 auto;
    display: block;

    padding: 12px 10px;
    border: 1px solid #38bdf8;
    border-radius: 6px;
    background: transparent;
    color: #38bdf8;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

button.btn:hover { background: #38bdf8; color: #000; }

.message {
    text-align: center;
    margin-bottom: 15px;
    color: #22c55e;
    transition: opacity 0.5s;
}

/* animation */
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">🌍 GlobeTrek Staff</div>
    <div class="links">
        <a href="staff-dashboard.php">Dashboard</a>
        <a href="staff-profile.php">Profile</a>
        <a href="staff-edit-profile.php">Edit Profile</a>
        
    </div>
</div>

<div class="container">

    <h2 class="title">Change Password</h2>

    <div class="card">

        <?php if($message): ?>
            <p class="message" id="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="password" name="current_password" placeholder="Current Password" required>
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>

            <button type="submit" name="submit" class="btn">Update Password</button>
        </form>

    </div>

</div>

    <script>
        // Hide message after 3 seconds
        setTimeout(function() {
            var msg = document.getElementById('message');
            if(msg) {
                msg.style.opacity = 1;
                var fadeEffect = setInterval(function () {
                    if (!msg.style.opacity) msg.style.opacity = 1;
                    if (msg.style.opacity > 0) msg.style.opacity -= 0.05;
                    else {
                        clearInterval(fadeEffect);
                        msg.style.display = 'none';
                    }
                }, 50);
            }
        }, 3000);
    </script>
</div>
</div>

</body>
</html>