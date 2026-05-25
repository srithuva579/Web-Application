<?php
session_start();
include('includes/db.php');

// 🔐 ADMIN CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$error = '';
$success = false;

// HANDLE PASSWORD CHANGE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // FETCH ADMIN CURRENT PASSWORD
    $result = $conn->query("SELECT password FROM users WHERE id = $admin_id");
    $admin = $result->fetch_assoc();

    // Check current password
    if (!password_verify($current_password, $admin['password'])) {
        $error = "Current password is incorrect!";
    } elseif ($new_password !== $confirm_password) {
        $error = "New password and confirm password do not match!";
    } else {
        // Update password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$hashed_password' WHERE id=$admin_id");
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
/* ===== BODY ===== */
body {
    margin:0;
    font-family: 'Poppins', sans-serif;
    color:#fff;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    background-size:400% 400%;
    animation: gradientBG 10s ease infinite;
}
@keyframes gradientBG {
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* ===== NAVBAR ===== */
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

/* ===== CONTAINER ===== */
.container {
    margin-top:80px;
    display:flex;
    justify-content:center;
    padding:40px;
}

/* ===== CARD ===== */
.card {
    background: rgba(255,255,255,0.05);
    padding:30px;
    border-radius:20px;
    backdrop-filter: blur(10px);
    box-shadow:0 8px 20px rgba(0,0,0,0.4);

    width:100%;
    max-width:420px;   /* 👈 controls form width */
}
/* ===== TITLE ===== */
h1 {
    text-align:center;
    margin-bottom:20px;
}

/* ===== INPUT FIELDS ===== */
.input-group {
    margin:12px 0;
}
.input-group label {
    display:block;
    margin-bottom:5px;
    font-size:14px;
}
.input-group input {
    width:100%;
    padding:10px 12px;
    border-radius:8px;
    border:none;
    outline:none;
    font-size:14px;
    box-sizing:border-box;
    background: rgba(255,255,255,0.08);
    color: #fff;
}

/* ===== BUTTONS ===== */
.btn-group {
    display:flex;
    justify-content:center;
    gap:15px;
    margin-top:20px;
    flex-wrap: wrap;
}
.btn {
    padding: 12px 25px;
    border-radius: 12px;
    background: rgba(255,255,255,0.08);
    color: #38bdf8;
    text-decoration: none;
    font-weight: 500;
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s ease;
    cursor:pointer;
    text-align:center;
    font-size:14px;
}
.btn:hover {
    background: #38bdf8;
    color: #000;
    transform: translateY(-3px);
}

/* ===== ERROR/SUCCESS ===== */
.error {
    color:#ff6b6b;
    text-align:center;
    margin-bottom:10px;
}
.success {
    color:#4ade80;
    text-align:center;
    margin-bottom:10px;
}

/* ===== RESPONSIVE ===== */
@media screen and (max-width: 500px) {
    .navbar {
        flex-direction: column;
        align-items: flex-start;
        padding: 10px 15px;
        gap: 10px;
    }
    .navbar a { margin-left:0; font-size:14px; }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div style="font-weight:600; font-size:18px;">🌍 GlobeTrek</div>
    <div>
        <a href="admin-profile.php">Profile</a>
        <a href="admin-dashboard.php">Dashboard</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h1>Change Password 🔒</h1>

        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <?php if($success) echo "<script>alert(' Password updated successfully!');window.location='admin-profile.php';</script>"; ?>

        <form method="POST">
            <div class="input-group">
                <label>Current Password</label>
                <input type="password" name="current_password" required>
            </div>

            <div class="input-group">
                <label>New Password</label>
                <input type="password" name="new_password" required>
            </div>

            <div class="input-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" required>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn">Update Password</button>
                <a href="admin-profile.php" class="btn">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>