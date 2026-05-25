<?php
session_start();
include('includes/db.php');
include('includes/notification.php');

// 🔐 Check login + role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

/* 🔔 NOTIFICATIONS */
$notiResult = $conn->query("
SELECT * FROM notifications 
WHERE target_role='admin'
AND type != 'booking'
ORDER BY created_at DESC
");
$notiCount = $conn->query("
SELECT COUNT(*) as total 
FROM notifications 
WHERE target_role='admin'
AND type != 'booking'
AND is_read = 0
")->fetch_assoc()['total'];
?>

<?php
// 👤 New users this month
$newUsers = $conn->query("
    SELECT COUNT(*) as total 
    FROM users 
    WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
")->fetch_assoc()['total'];

// 📦 New bookings this month
$newBookings = $conn->query("
    SELECT COUNT(*) as total 
    FROM bookings 
    WHERE MONTH(booking_date) = MONTH(CURRENT_DATE())
")->fetch_assoc()['total'];

// ❌ Cancelled bookings this month
$cancelledBookings = $conn->query("
    SELECT COUNT(*) as total 
    FROM bookings 
    WHERE status = 'cancelled'
    AND MONTH(booking_date) = MONTH(CURRENT_DATE())
")->fetch_assoc()['total'];

// 👥 Total users (overall)
$totalUsers = $conn->query("
    SELECT COUNT(*) as total FROM users
")->fetch_assoc()['total'];
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #fff;

    /* 🌈 Animated Background */
    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* HEADER (GLASS STYLE) */
.header {
    position: relative;
    top: 0;
    left: 0;
    width: 100%;
    height: 65px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    

    background: rgba(15, 23, 42, 0.75);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    border-bottom: 1px solid rgba(255,255,255,0.08);
    z-index: 1000;
}

.logo {
    font-size: 20px;
    font-weight: 600;
}

.nav-links {
    display: flex;
    gap: 20px;
    transform: translateX(-30px);
    align-items: center;
    flex-wrap: wrap;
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

/* 🔔 NOTIFICATIONS */
.notif {
    position: relative;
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
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;

    display: none;
    padding: 10px;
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
    margin: 3px 0 0;
}

/* MAIN */
.main {
    padding: 25px 30px 30px 30px;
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
    gap: 20px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.05);
    padding: 20px;
    border-radius: 15px;
    border: 1px solid rgba(255,255,255,0.08);
    transition: 0.3s;
    text-align: center;
    backdrop-filter: blur(10px);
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

.chart-card {
    margin: 40px auto 0 auto;
    width: 90%;
    max-width: 900px;

    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 18px;
    padding: 20px;

    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.chart-header h3 {
    margin: 0;
    font-size: 18px;
}

.chart-header p {
    margin: 3px 0 0;
    font-size: 12px;
    color: #94a3b8;
}

canvas {
    max-height: 300px;
}
</style>

<!-- HEADER -->
<div class="header">
    <div class="logo">🌍 GlobeTrek</div>

    <div class="nav-links">

        <!-- 🔔 NOTIFICATION -->
        <div class="notif">
            <a href="#" onclick="toggleNoti()">🔔 <span class="badge"><?php echo $notiCount; ?></span></a>

            <div class="dropdown" id="notiBox">
                <h4>Notifications</h4>

                <?php while($n = $notiResult->fetch_assoc()): ?>
                    <div class="item">
                        <b><?php echo htmlspecialchars($n['title']); ?></b>
                        <p><?php echo htmlspecialchars($n['message']); ?></p>
                    </div>
                <?php endwhile; ?>

            </div>
        </div>

        <a href="admin-dashboard.php">Dashboard</a>
        <a href="admin-profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

    <div class="top-box">
        <h1>Welcome Admin, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h1>
    </div>

    <div class="grid">

        <div class="card">
            <i class="fa fa-users"></i>
            <h3>Manage Users</h3>
            <p>View, edit and remove users</p>
            <a href="manage-users.php">Open</a>
        </div>

        <div class="card">
            <i class="fa fa-user-tie"></i>
            <h3>Manage Staff</h3>
            <p>Handle staff accounts</p>
            <a href="manage-staff.php">Open</a>
        </div>

        <div class="card">
            <i class="fa fa-map"></i>
            <h3>Manage Packages</h3>
            <p>Add or edit travel packages</p>
            <a href="manage-packages.php">Open</a>
        </div>

        <div class="card">
            <i class="fa fa-chart-line"></i>
            <h3>Reports</h3>
            <p>View bookings & revenue</p>
            <a href="view-reports.php">View</a>
        </div>

    </div>

</div>

<div class="chart-card">

    <div class="chart-header">
        <div>
            <h3>📊 This Month Analytics</h3>
            <p>Users, bookings and cancellations overview</p>
        </div>
    </div>

    <canvas id="monthlyChart"></canvas>

</div>
<!-- JS -->
<script>
function toggleNoti() {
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('monthlyChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Users', 'Bookings', 'Cancelled'],
        datasets: [{
            label: 'Activity',
            data: [
                <?php echo $newUsers; ?>,
                <?php echo $newBookings; ?>,
                <?php echo $cancelledBookings; ?>
            ],
            borderColor: '#38bdf8',
            backgroundColor: 'rgba(56,189,248,0.15)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#fff',
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            x: {
                ticks: { color: "#cbd5e1" },
                grid: { display: false }
            },
            y: {
                ticks: { color: "#cbd5e1" },
                grid: { color: "rgba(255,255,255,0.05)" },
                beginAtZero: true
            }
        }
    }
});
</script>