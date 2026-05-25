<?php
session_start();
include('includes/db.php');
include('includes/notification.php');

// 🔐 Check login + role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: index.php");
    exit();
}


/* 🔔 NOTIFICATIONS (STAFF) */
$notiResult = $conn->query("
SELECT * FROM notifications
WHERE LOWER(target_role) = 'staff'
ORDER BY created_at DESC
");


$notiCount = $conn->query("     
SELECT COUNT(*) as total 
FROM notifications 
WHERE LOWER(target_role)='staff'
AND is_read = 0
")->fetch_assoc()['total'];


?>



<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #fff;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    background-size: 400% 400%;
    animation: gradientBG 10s ease infinite;
}

/* HEADER */
.header {
    width: 100%;
    height: 65px;
    background: #020617;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 0px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.logo {
    font-size: 20px;
    color: #f5f7f8;
    font-weight: 600;
}

.nav-links {
    display: flex;
    transform: translateX(-30px);
    gap: 20px;
}

.nav-links a {
    color: #cbd5e1;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #38bdf8;
}

/* 🔔 NOTIFICATION */
.notif {
    position: relative;
    display: flex;
    align-items: center;
}

.badge {
    background: red;
    color: white;
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 50%;
    margin-left: 5px;
}

.dropdown {
    position: absolute;
    right: 0;
    top: 40px;
    width: 280px;
    background: rgba(15,23,42,0.95);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    display: none;
    padding: 10px;
    z-index: 999;
}

.dropdown h4 {
    margin: 5px 0 10px;
    color: #38bdf8;
}

.item {
    padding: 8px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.item p {
    font-size: 12px;
    color: #94a3b8;
}

/* MAIN */
.main {
    padding: 30px;
}

/* STAFF TITLE */
.staff-title {
    font-size: 22px;
    color: #38bdf8;
    margin-bottom: 5px;
}

.staff-sub {
    color: #94a3b8;
    margin-bottom: 20px;
}

/* TOP BOX */
.top-box {
    margin-bottom: 10px;
    padding: 0;
    background: transparent;
    border: none;
    backdrop-filter: none;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
    gap: 30px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.05);
    padding: 30px;
    border-radius: 15px;
    border: 1px solid rgba(255,255,255,0.08);
    transition: 0.3s;
    text-align: center;
}

.card:hover {
    transform: translateY(-5px);
    background: rgba(255,255,255,0.08);
}

.card i {
    font-size: 30px;
    color: #38bdf8;
    margin-bottom: 10px;
}

.card h3 {
    margin-bottom: 8px;
}

.card p {
    font-size: 14px;
    color: #94a3b8;
}

/* BUTTON */
.card a {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 15px;
    border-radius: 8px;
    background: #38bdf8;
    color: #000;
    text-decoration: none;
    font-weight: 600;
}

.card a:hover {
    background: #0ea5e9;
}

/* animation */
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.bottom-panel {
    margin-top: 40px;
    padding: 20px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 15px;
    backdrop-filter: blur(10px);
}

.bottom-panel h3 {
    margin-bottom: 15px;
    color: #38bdf8;
}

/* small stat cards */
.mini-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
}

.mini-box {
    background: rgba(255,255,255,0.05);
    padding: 15px;
    border-radius: 12px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.08);
}

.mini-box h4 {
    font-size: 14px;
    color: #94a3b8;
    margin-bottom: 5px;
}

.mini-box p {
    font-size: 18px;
    font-weight: bold;
    color: #fff;
}
</style>

<!-- HEADER -->
<div class="header">
    <div class="logo">🌍 GlobeTrek</div>

    <div class="nav-links">

    <!-- 🔔 NOTIFICATION BELL -->
<div class="notif">
    <a href="#" onclick="toggleNoti()">
        🔔 <span class="badge"><?php echo $notiCount; ?></span>
    </a>

    <div class="dropdown" id="notiBox">
        <h4>Notifications</h4>

        <?php if ($notiResult->num_rows > 0): ?>
            <?php while($n = $notiResult->fetch_assoc()): ?>
                <div class="item">
                    <b><?php echo htmlspecialchars($n['title']); ?></b>   //Converts special characters into safe format
                    <p><?php echo htmlspecialchars($n['message']); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="item">
                <p>No notifications</p>
            </div>
        <?php endif; ?>

    </div>
</div>
        <a href="staff-dashboard.php">Dashboard</a>
        <a href="staff-profile.php">Profile</a>
        <a href="logout.php">Logout</a>

        
    </div>
</div>

<!-- MAIN -->
<div class="main">

    
    

    <!-- WELCOME BOX -->
    <div class="top-box">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h1>
    </div>

    <!-- CARDS -->
    <div class="grid">  

        <div class="card">
            <i class="fa fa-suitcase"></i>
            <h3>Manage Bookings</h3>
            <p>View and update customer bookings</p>
            <a href="manage-bookings.php">Open</a>
        </div>

        <div class="card">
            <i class="fa fa-map"></i>
            <h3>Update Packages</h3>
            <p>Edit travel package details</p>
            <a href="update-packages.php">Open</a>
        </div>

        <div class="card">
            <i class="fa fa-comments"></i>
            <h3>User Queries</h3>
            <p>Respond to customer questions</p>
            <a href="user-queries.php">Open</a>
        </div>

        <div class="card">
    <i class="fa fa-hotel"></i>
    <h3>Manage Accommodation</h3>
    <p>View and manage hotel bookings</p>
    <a href="manage-accommodation.php">Open</a>
</div>

    </div>

    <!-- 📊 BOTTOM ACTIVITY PANEL -->
<div class="bottom-panel">

    <h3>📊 Today Summary</h3>

    <div class="mini-grid">

        <div class="mini-box">
            <h4>New Bookings</h4>
            <p>12</p>
        </div>

        <div class="mini-box">
            <h4>Pending</h4>
            <p>5</p>
        </div>

        <div class="mini-box">
            <h4>Completed</h4>
            <p>8</p>
        </div>

        <div class="mini-box">
            <h4>Messages</h4>
            <p>3</p>
        </div>

    </div>

</div>

    <script>
function toggleNoti() {   //Shows/hides notification panel when bell icon is clicked
    let box = document.getElementById("notiBox");
    box.style.display = (box.style.display === "block") ? "none" : "block";
}
</script>

<script>
function loadNotifications() {
    fetch('ajax/get_notifications.php')
    .then(res => res.json())
    .then(data => {
        document.getElementById("notiBox").innerHTML = "";

        data.forEach(n => {
            document.getElementById("notiBox").innerHTML += `
                <div class="item">
                    <b>${n.title}</b>
                    <p>${n.message}</p>
                </div>
            `;
        });

        document.querySelector(".badge").innerText = data.length;
    });
}

setInterval(loadNotifications, 3000);
loadNotifications();
</script>

</div>