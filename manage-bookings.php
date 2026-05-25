<?php
session_start();
include(__DIR__ . '/includes/db.php');

// Only staff or admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    header("Location: index.php");
    exit();
}

// Search filter
$search = $_GET['search'] ?? '';
$search_sql = $conn->real_escape_string($search);

// Fetch bookings
$sql = "
    SELECT b.id, b.booking_date, b.status, b.persons, b.total_price,
           u.username,
           tp.plan_name
    FROM bookings AS b
    LEFT JOIN users AS u ON b.user_id = u.id
    LEFT JOIN trip_plans AS tp ON b.plan_id = tp.id
    WHERE 1=1
";

if (!empty($search)) {
    $sql .= " AND (u.username LIKE '%$search_sql%' OR tp.plan_name LIKE '%$search_sql%' OR b.status LIKE '%$search_sql%')";
}

$sql .= " ORDER BY b.booking_date DESC";
$result = $conn->query($sql);
if (!$result) die("SQL Error: " . $conn->error);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Bookings</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ===== BACKGROUND ===== */
body {
    margin:0;
    font-family: Poppins, sans-serif;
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
    position: relative;
    width: 100%;
    padding: 20px 0;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.95);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 20px;
    z-index: 10;
}
.navbar .logo {
    font-size: 20px;
    font-weight: 600;
}

.navbar .links {
    display: flex;
    gap: 8px;
    transform: translateX(-30px);
}

.navbar .links a {
    color: #fff;
    text-decoration: none;
    font-size: 15px;
    padding: 4px 6px;
    margin-left: 10px;
}
.navbar .links a:hover { color: #38bdf8; }

/* ===== CONTAINER ===== */
.container {
    max-width: 1200px;
    padding: 20px;
    margin: auto;
}

/* ===== FLASH MESSAGE ===== */
.flash-message {
    text-align:center;
    font-size:18px;
    color:#38bdf8;
    font-weight:600;
    margin-bottom:20px;
}

/* ===== SEARCH BAR ===== */
.search-bar {
    margin-bottom: 30px;
    text-align: center;
}
.search-bar input[type="text"] {
    padding: 10px 14px;
    border-radius: 6px;
    border: none;
    width: 300px;
}
.search-bar button {
    padding: 10px 16px;
    border-radius: 6px;
    border: none;
    background: #38bdf8;
    color: #000;
    font-weight: 500;
    cursor: pointer;
}
.search-bar button:hover {
    background: #0ea5e9;
}

/* ===== CARDS ===== */
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px,1fr));
    gap: 20px;
}
.card {
    background: rgba(255,255,255,0.05);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.2);
    transition: 0.3s;
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}
.card-header {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 12px;
    color: #38bdf8;
}
.card div { margin: 5px 0; }
.status { font-weight: 600; text-transform: capitalize; }

/* ===== BUTTONS ===== */
.card-actions {
    margin-top: 15px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
.card-actions button {
    padding: 8px 16px;
    border-radius: 6px;
    border: none;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
}
.btn-reset { background: #276dbe; color: #fcfbfb; }
.btn-reset:hover { background: #0f0856; }
.btn-delete { background: #ef4444; color: #fff; }
.btn-delete:hover { background: #b91c1c; }

/* ===== RESPONSIVE ===== */
@media(max-width:500px){
    .card-actions { flex-direction: column; }
    .card-actions button { width: 100%; }
    .search-bar input[type="text"] { width: 80%; }
}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">🌍 GlobeTrek</div>
    <div class="links">
        <a href="index.php">Logout</a>
        <a href="staff-dashboard.php">Dashboard</a>
    </div>
</div>

<div class="container">
<h1>Manage Bookings</h1>

<!-- Flash message -->
<?php if(isset($_SESSION['message'])): ?>
    <div class="flash-message"><?= $_SESSION['message']; ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<!-- Search -->
<div class="search-bar">
    <form method="get">
        <input type="text" name="search" placeholder="Search by user, plan, or status" value="<?= htmlspecialchars($search) ?>">
        <button type="submit"><i class="fa fa-search"></i> Search</button>
    </form>
</div>

<!-- Cards -->
<div class="card-grid">
<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <div class="card-header"><?= htmlspecialchars($row['plan_name'] ?? 'N/A') ?></div>
            <div><strong>User:</strong> <?= htmlspecialchars($row['username'] ?? 'N/A') ?></div>
            <div><strong>Booking Date:</strong> <?= htmlspecialchars($row['booking_date'] ?? 'N/A') ?></div>
            <div><strong>Persons:</strong> <?= htmlspecialchars($row['persons'] ?? 0) ?></div>
            <div><strong>Total Price:</strong> $<?= number_format($row['total_price'] ?? 0,2) ?></div>
            <div class="status"><strong>Status:</strong> <?= htmlspecialchars($row['status'] ?? 'Pending') ?></div>
            <div class="card-actions">
                <form method="GET" action="update-status.php">
        <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
        <button class="btn-reset" type="submit">
            Update Status
        </button>
    </form>
                <form method="post" action="delete-booking.php" onsubmit="return confirm('Are you sure you want to delete this booking?');">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button class="btn-delete" type="submit">Delete</button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center;font-size:18px;color:#fff;">No bookings found.</p>
<?php endif; ?>
</div>
</div>
</body>
</html>