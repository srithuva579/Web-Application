<?php
session_start();
include('includes/db.php');

// 🔐 USER CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

include('includes/header.php');

// Fetch user info
$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $result->fetch_assoc();
?>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #0f172a;
    color: #fff;
}

/* WRAPPER */
.profile-wrapper {
    padding: 40px;
}

/* CARD */
.profile-card {
    max-width: 490px;
    width: 100%;              /* ✅ add this */
    margin: 50px auto;        /* ✅ center + spacing */
    padding: 30px;
    border-radius: 40px;      /* ✅ your new style */
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    gap: 20px; 
}

.profile-wrapper {
    display: flex;
    justify-content: flex-start; /* left */
    /* center */
    justify-content: center;
    /* right */
    justify-content: flex-end;
}



/* HEADER */
.profile-card h2 {
    text-align: center;
    margin-bottom: 5px;
}

.profile-card p {
    text-align: center;
    color: #94a3b8;
    margin-bottom: 25px;
}

/* ROW */
.profile-item {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.profile-item:last-child {
    border-bottom: none;
}
.profile-item .value {
    transform: translateX(-35px);
}

.label {
    color: #94a3b8;
    transform: translateX(35px);
}

.value {
    font-weight: 500;
    
}

/* BUTTON GROUP */
.button-group {
    margin-top: 25px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

/* SAME BUTTON STYLE */
.profile-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 48px;
    border-radius: 12px;
    background: rgba(255,255,255,0.08);
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    border: 1px solid rgba(255,255,255,0.15);
    transition: 0.3s;
}

/* hover same style effect */
.profile-btn:hover {
    transform: translateY(-3px);
    background: linear-gradient(135deg, #04073e, #0f1010);
    box-shadow: 0 10px 20px rgba(0,0,0,0.4);
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .profile-wrapper {
        padding: 20px;
    }

    .button-group {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- MAIN -->
<div class="profile-wrapper">

    <div class="profile-card">

        <h2>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?> 👤</h2>
        <p>Your Profile Details</p>

        <div class="profile-item">
            <span class="label">Full Name</span>
            <span class="value"><?php echo htmlspecialchars($user['fullname'] ?? 'Not Provided'); ?></span>
        </div>

        <div class="profile-item">
            <span class="label">Email</span>
            <span class="value"><?php echo htmlspecialchars($user['email'] ?? 'Not Provided'); ?></span>
        </div>

        <div class="profile-item">
            <span class="label">Username</span>
            <span class="value"><?php echo htmlspecialchars($user['username'] ?? 'Not Provided'); ?></span>
        </div>

        <div class="profile-item">
            <span class="label">Phone</span>
            <span class="value"><?php echo htmlspecialchars($user['phone'] ?? 'Not Provided'); ?></span>
        </div>

        <!-- BUTTONS -->
        <div class="button-group">
            <a href="edit-profile.php" class="profile-btn">Edit Profile</a>
            <a href="change-password.php" class="profile-btn">Change Password</a>
        </div>

    </div>

</div>