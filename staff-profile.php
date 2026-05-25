<?php
session_start();
include(__DIR__ . '/includes/db.php');

// Only staff or admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    header("Location: index.php");
    exit();
}

// Fetch logged-in staff/admin info from users table
$user_id = $_SESSION['user_id'];
$sql = "SELECT id, fullname, username, email, phone FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Profile</title>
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
    display: flex;
    position: relative;
    justify-content: space-between;
    background:   #1e293b;
    align-items: center;
    padding: 20px;
}

.nav-links {
    display: flex;
    gap: 20px;
}

.right-links {
    display: flex;
    gap: 12px;
}

.navbar a {
    color:#fff;
    text-decoration:none;
    margin-left:12px;
}

.navbar a:hover {
    color:#38bdf8;
}

.container {
    margin: 60px auto;
    max-width: 600px;
    margin: 120px auto;
    padding: 20px;
    margin-top: 60px;
    
    margin-left: auto;
    margin-right: auto;
}

h2 {
    text-align: center;
    color: #38bdf8;
    margin-bottom: 20px;
}

/* Card style for profile */
.card {
    background: rgba(255,255,255,0.05);
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.card p {
    margin: 10px 0;
    font-size: 16px;
}

.info-row {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 170px; /* 👈 controls space between label and value */
    margin: 10px 0;
}

.label {
    font-weight: 600;
    min-width: 120px; /* keeps all labels aligned */
    transform: translateX(100px);
}

.value {
    color: #fff;
}

/* Buttons */
.button-group {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

button.btn, a.btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 0;
    border: 1px solid #38bdf8;
    border-radius: 6px;
    background: transparent;
    color: #edf1f2;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
}

button.btn:hover, a.btn:hover {
    background: #38bdf8;
    color: #000;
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
        <a href="index.php">Logout</a>
    </div>
</div>

<div class="container">
<h2>My Profile</h2>

<div class="card">
    <div class="info-row">
    <span class="label">Full Name:</span>
    <span class="value"><?= htmlspecialchars($staff['fullname']) ?></span>
</div>

<div class="info-row">
    <span class="label">Username:</span>
    <span class="value"><?= htmlspecialchars($staff['username']) ?></span>
</div>

<div class="info-row">
    <span class="label">Email:</span>
    <span class="value"><?= htmlspecialchars($staff['email']) ?></span>
</div>

<div class="info-row">
    <span class="label">Phone:</span>
    <span class="value"><?= htmlspecialchars($staff['phone']) ?></span>
</div>
    <div class="button-group">
        <a href="staff-edit-profile.php" class="btn">Edit Profile</a>
        <a href="staff-change-password.php" class="btn">Change Password</a>
    </div>
</div>

</div>

</body>
</html>