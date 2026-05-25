<?php
session_start();
include('includes/db.php');

// 🔐 ADMIN CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Fetch admin info
$admin_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id = $admin_id");
$admin = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Profile</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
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

/* NAVBAR */
.navbar {
    position: relative
    width: 100%;
    top: 0;
    right: 5px;
    left : 0;
    transform: translateX(-4px);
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
    margin-left:15px;
}
.navbar a:hover {
    color:#38bdf8;
}



/* CONTAINER */
.container {
    margin-top:90px;
    max-width:550px;
    margin: 50px auto 40px;
    padding:0px;
}

/* PROFILE CARD */
.profile-card {
    background: rgba(255,255,255,0.05);
    padding: 35px;
    border-radius: 20px;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

/* HEADER */
.profile-card h1 {
    font-size: 28px;
    margin-bottom: 10px;
    text-align: center;
}
.profile-card p {
    text-align: center;
    margin-bottom: 25px;
}

/* FIELDS */
.profile-field {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    margin: 12px 0;
    font-size: 16px;
    gap: 200px; /* controls spacing */
}
.profile-field .label {
    font-weight: 600;
    min-width: 120px;
    transform: translateX(100px);
}
.profile-field .value {
    flex: 1;
    padding-right: 20px; 
    transform: translateX(-55px);
}

/* BUTTONS */
.button-group {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 25px;
}

.dashboard-btn {
    padding: 12px 25px;
    border-radius: 12px;
    background: rgba(255,255,255,0.08);
    color: #38bdf8;
    text-decoration: none;
    font-weight: 500;
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s ease;
}

.dashboard-btn:hover {
    background: #38bdf8;
    color: #000;
    transform: translateY(-3px);
}

/* RESPONSIVE */
@media screen and (max-width: 600px) {
    .profile-field {
        flex-direction: column;
        gap: 5px;
    }
    .profile-field .value {
        text-align: left;
    }
    .button-group {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div style="font-weight:600; font-size:18px;">🌍 GlobeTrek</div>
    <div>
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="index.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="profile-card">
        <h1>Hello, <?= htmlspecialchars($admin['username'] ?? 'Admin') ?> 👑</h1>
        <p>Your Profile Details</p>

        <div class="profile-field">
            <div class="label">Full Name:</div>
            <div class="value"><?= htmlspecialchars($admin['fullname'] ?? 'Not Provided') ?></div>
        </div>

        <div class="profile-field">
            <div class="label">Email:</div>
            <div class="value"><?= htmlspecialchars($admin['email'] ?? 'Not Provided') ?></div>
        </div>

        <div class="profile-field">
            <div class="label">Username:</div>
            <div class="value"><?= htmlspecialchars($admin['username'] ?? 'Not Provided') ?></div>
        </div>

        <div class="profile-field">
            <div class="label">Phone:</div>
            <div class="value"><?= htmlspecialchars($admin['phone'] ?? 'Not Provided') ?></div>
        </div>

        <div class="button-group">
            <a href="edit-admin-profile.php" class="dashboard-btn">Edit Profile</a>
            <a href="change-admin-password.php" class="dashboard-btn">Change Password</a>
        </div>
    </div>

</div>

<!-- ✅ SYSTEM NOTIFICATION -->
<script>
<?php if(isset($_GET['updated'])): ?>
    alert(" Profile updated successfully!");
<?php endif; ?>
</script>

</body>
</html>