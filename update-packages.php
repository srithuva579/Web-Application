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

// Fetch packages
$sql = "SELECT * FROM trip_plans WHERE 1=1";
if (!empty($search)) {
    $sql .= " AND (plan_name LIKE '%$search_sql%' OR details LIKE '%$search_sql%')";
}
$sql .= " ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Dashboard - Manage Packages</title>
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
.navbar a { color:#fff; margin-left:15px; text-decoration:none; }
.navbar a:hover { color:#38bdf8; }
.container { max-width:1200px;  margin:20px auto 50px auto; padding:0px; }
input[type="text"] { padding:8px; border-radius:6px; border:none; width:250px; }
/* BUTTONS - Modern style like Staff Management */
button.btn, a.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 14px;
    border: 1px solid #38bdf8;   /* border color */
    border-radius: 6px;           /* rounded corners */
    background: transparent;       /* transparent bg */
    color: #38bdf8;               /* text color */
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
    min-width: 80px;
    box-sizing: border-box;
}

button.btn:hover, a.btn:hover {
    background: #38bdf8;  /* hover background */
    color: #000;           /* hover text color */
}

/* Danger button (red, for delete) */
button.btn-danger, a.btn-danger {
    border: 1px solid #ef4444;
    background: transparent;
    color: #ef4444;
}

button.btn-danger:hover, a.btn-danger:hover {
    background: #ef4444;
    color: #fff;
}
.table-wrapper { overflow-x:auto; margin-top:20px; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid rgba(255,255,255,0.2); text-align:left; }
th { background: rgba(255,255,255,0.1); }
tr:hover { background: rgba(56,189,248,0.1); }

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
    <div class="logo">🌍 GlobeTrek</div>
    <div class="links">
        <a href="staff-dashboard.php">Dashboard</a>
        <a href="index.php">Logout</a>
    </div>
</div>

<h2 class="page-title">📦 Manage Packages</h2>

<div class="container">

<form method="get">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by plan name or details...">
    <button class="btn" type="submit">Search</button>
</form>

<div class="table-wrapper">
<table>
<tr>
    <th>ID</th>
    <th>Plan Name</th>
    <th>Place ID</th>
    <th>Price</th>
    <th>Actions</th>
</tr>

<?php if($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['plan_name']) ?></td>
        <td><?= $row['place_id'] ?></td>
        <td>₹<?= number_format($row['price'],2) ?></td>
        <td>
            <!-- Staff can only update -->
            <a class="btn" href="edit-packages-staff.php?id=<?= $row['id'] ?>">Edit</a>
            <!-- Optional: delete if staff allowed -->
            <!--<a class="btn btn-danger" href="delete-package.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this package?')">Delete</a>-->
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="5" style="text-align:center;">No packages found</td>
</tr>
<?php endif; ?>
</table>
</div>
</div>

</body>
</html>