<?php
session_start();
include(__DIR__ . '/includes/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// STATS
$total_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(total_price) as total FROM bookings")->fetch_assoc()['total'];
$pending_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='pending'")->fetch_assoc()['total'];
$confirmed_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='confirmed'")->fetch_assoc()['total'];
$cancelled_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='cancelled'")->fetch_assoc()['total'];

// SEARCH
$search = $_GET['search'] ?? '';
$search_sql = $conn->real_escape_string($search);

$query = "SELECT b.id, u.username, b.plan_id, b.persons, b.total_price, b.status, b.booking_date
          FROM bookings b
          JOIN users u ON u.id = b.user_id
          WHERE u.username LIKE '%$search_sql%' 
          OR b.plan_id LIKE '%$search_sql%' 
          OR b.status LIKE '%$search_sql%'
          ORDER BY b.booking_date DESC
          LIMIT 50";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Reports</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<style>
body {
    margin:0;
    font-family:Poppins;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    background-size:400% 400%;
    animation: gradientBG 15s ease infinite;
    color:#fff;
}
@keyframes gradientBG {
    0%{background-position:0% 50%;}50%{background-position:100% 50%;}100%{background-position:0% 50%;}
}
.navbar {
    position: fixed; top:0; left:0; width:100%; padding:12px 0px;
    backdrop-filter: blur(12px); background:rgba(15,23,42,0.8);
    display:flex; justify-content:space-between; align-items:center; z-index:1000;
    flex-wrap:wrap;
}
.navbar .logo {font-weight:600; font-size:20px; white-space:nowrap;}
.navbar .links {display:flex; gap:15px;transform: translateX(-30px); flex-wrap:wrap;}
.navbar a {color:#fff; text-decoration:none; font-size:14px; padding:5px 8px;}
.navbar a:hover {color:#38bdf8;}
@media(max-width:600px){.navbar{flex-direction:column;align-items:flex-start}.navbar .links{width:100%;margin-top:8px;}}

.container {margin-top:120px; padding:55px; max-width:1200px; margin:auto;}
.stats {display:flex; gap:20px; flex-wrap:wrap; margin-bottom:20px;}
.card {background: rgba(255,255,255,0.08); padding:20px; border-radius:12px; min-width:140px; text-align:center; transition:0.3s;}
.card:hover {background: rgba(56,189,248,0.2);}
.card h3 {margin:0; font-size:16px; font-weight:500; color:#38bdf8;}
.card p {margin:5px 0 0; font-size:18px; font-weight:600;}
input {padding:8px; border-radius:6px; border:none; margin:5px;}
.btn {padding:6px 12px; border:1px solid #38bdf8; background:transparent; color:#38bdf8; border-radius:6px; cursor:pointer;}
.btn:hover {background:#38bdf8; color:#000;}
.table-wrapper {overflow-x:auto;}
table {width:100%; border-collapse:collapse; font-size:15px; margin-top:15px;}
th {background:rgba(255,255,255,0.1); text-align:left;}
th, td {padding:12px; border-bottom:1px solid rgba(255,255,255,0.1);}
tr:hover {background: rgba(56,189,248,0.1);}
.status {padding:4px 8px; border-radius:6px; font-weight:500; text-transform:capitalize;}
.status.pending {background:#facc15; color:#000;}
.status.confirmed {background:#16a34a; color:#fff;}
.status.cancelled {background:#ef4444; color:#fff;}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">🌍 GlobeTrek</div>
    <div class="links">
        <a href="admin-dashboard.php">Dashboard</a>
        
    </div>
</div>

<div class="container">
<h2>📊 Booking Reports</h2>

<div class="stats">
    <div class="card"><h3>Total Bookings</h3><p><?= $total_bookings ?></p></div>
    <div class="card"><h3>Total Revenue</h3><p>₹<?= number_format($total_revenue,2) ?></p></div>
    <div class="card"><h3>Pending</h3><p><?= $pending_bookings ?></p></div>
    <div class="card"><h3>Confirmed</h3><p><?= $confirmed_bookings ?></p></div>
    <div class="card"><h3>Cancelled</h3><p><?= $cancelled_bookings ?></p></div>
</div>

<form method="GET" style="margin-bottom:15px;">
    <input type="text" name="search" value="<?= $search ?>" placeholder="Search by user, plan ID, status...">
    <button class="btn">Search</button>
</form>

<div class="table-wrapper">
<table>
<tr>
<th>ID</th><th>User</th><th>Plan ID</th><th>Persons</th><th>Total Price</th><th>Status</th><th>Booking Date</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['plan_id'] ?></td>
<td><?= $row['persons'] ?></td>
<td>₹<?= number_format($row['total_price'],2) ?></td>
<td><span class="status <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
<td><?= date("d-m-Y H:i", strtotime($row['booking_date'])) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>
</body>
</html>