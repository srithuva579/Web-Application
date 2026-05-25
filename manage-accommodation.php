<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: index.php");
    exit();
}

/* DELETE */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM accommodation_bookings WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage-accommodation.php");
    exit();
}

/* UPDATE STATUS */
if (isset($_GET['status']) && isset($_GET['id'])) {
    $status = $_GET['status'];
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("UPDATE accommodation_bookings SET payment_status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: manage-accommodation.php");
    exit();
}

/* SEARCH */
$search = $_GET['search'] ?? '';

if ($search != '') {
    $stmt = $conn->prepare("
        SELECT * FROM accommodation_bookings 
        WHERE place_name LIKE CONCAT('%', ?, '%') 
        ORDER BY created_at DESC
    ");
    $stmt->bind_param("s", $search);
} else {
    $stmt = $conn->prepare("
        SELECT * FROM accommodation_bookings 
        ORDER BY created_at DESC
    ");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Accommodation</title>

<style>
body{
    margin:0;
    font-family:Poppins, sans-serif;
    background: linear-gradient(-45deg,#0f172a,#1e293b,#020617);
    background-size:400% 400%;
    animation:bg 10s ease infinite;
    color:#fff;
}

@keyframes bg{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* HEADER */
.header{
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:rgba(255,255,255,0.03);
    backdrop-filter:blur(10px);
    position:sticky;
    top:0;
    z-index:1000;
}

.logo{
    font-size:18px;
    font-weight:bold;
}

.nav a{
    color:#fff;
    text-decoration:none;
    margin-left:15px;
    padding:6px 10px;
    border-radius:8px;
}

.nav a:hover{
    background:rgba(56,189,248,0.2);
    color:#38bdf8;
}

/* TITLE */
.page-title{
    text-align:center;
    font-size:22px;
    margin:20px 0;
    color:#38bdf8;
    font-weight:600;
}

/* CONTAINER */
.container{
    padding:20px 30px;
}

/* SEARCH */
.search-container{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.search-container input{
    flex: none;          /* ❌ remove stretching */
    width:220px; 
    padding:12px;
    border-radius:10px;
    border:none;
    background:rgba(255,255,255,0.08);
    color:#fff;
}

.search-container button{
    padding:8px 14px;
    border:1px solid #38bdf8;
    background:transparent;
    color:#38bdf8;
    border-radius:6px;
    cursor:pointer;
    font-weight:500;
    transition:0.3s ease;
}

.search-container button:hover{
    background:#38bdf8;
    color:#000;
    transform:translateY(-1px);
}

.search-container button:active{
    transform:scale(0.95);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.05);
    border-radius:10px;
    overflow:hidden;
}

th, td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

th{
    background:rgba(255,255,255,0.08);
}

/* IMAGE */
td img{
    width:65px;
    height:50px;
    object-fit:cover;
    border-radius:6px;
    background:#1e293b;
}

/* DROPDOWN */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropbtn {
    background: rgba(255,255,255,0.08);
    color: #fff;
    padding: 8px 12px;
    border-radius: 8px;
    border:1px solid rgba(255,255,255,0.1);
    cursor: pointer;
}

.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background: #0f172a;
    min-width: 160px;
    border-radius: 10px;
    overflow: hidden;
    z-index: 999;
}

.dropdown-content a {
    color: #fff;
    padding: 10px;
    display: block;
    text-decoration: none;
    font-size: 13px;
}

.dropdown-content a:hover {
    background: rgba(255,255,255,0.08);
}

.dropdown:hover .dropdown-content {
    display: block;
}

/* STATUS */
.status{
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="logo">🌍 GlobeTrek</div>
    <div class="nav">
        <a href="staff-dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- CONTENT -->
<div class="container">

<h2>🏨 Manage Accommodation</h2>



<!-- SEARCH -->
<form method="GET">
    <div class="search-container">
        <input type="text" name="search" placeholder="🔍 Search booking..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </div>
</form>

<table>

<tr>
    <th>Image</th>
    <th>Place</th>
    <th>Location</th>
    <th>Days</th>
    <th>Total</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if ($result->num_rows == 0): ?>
<tr>
    <td colspan="7">No bookings found</td>
</tr>
<?php endif; ?>

<?php while($row = $result->fetch_assoc()): ?>

<?php
/* 🔥 DO NOT MODIFY IMAGE - DIRECT DISPLAY ONLY */
$image = trim($row['image'] ?? '');

if (empty($image)) {
    $image = "images/default.jpg";
}
?>

<tr>

<td>
    <img 
        src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
        loading="lazy"
        referrerpolicy="no-referrer"
        onerror="this.onerror=null;this.src='images/default.jpg';"
    >
</td>

<td><?= htmlspecialchars($row['place_name']) ?></td>
<td><?= htmlspecialchars($row['location']) ?></td>
<td><?= $row['days'] ?></td>
<td>$<?= $row['total_price'] ?></td>

<td>
<?php
$status = strtolower($row['payment_status']);
$color = "#94a3b8";

if ($status == "paid") $color = "#22c55e";
if ($status == "pending") $color = "#facc15";
if ($status == "cancelled") $color = "#ef4444";
?>

<span class="status" style="background:<?= $color ?>">
    <?= strtoupper($status) ?>
</span>
</td>

<td>

<div class="dropdown">
    <button class="dropbtn">⚙ Actions</button>

    <div class="dropdown-content">
        <a href="?id=<?= $row['id'] ?>&status=paid">✔ Paid</a>
        <a href="?id=<?= $row['id'] ?>&status=pending">⏳ Pending</a>
        <a href="?id=<?= $row['id'] ?>&status=cancelled">❌ Cancel</a>
        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">🗑 Delete</a>
    </div>
</div>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>