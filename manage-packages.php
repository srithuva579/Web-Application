<?php
session_start();
include(__DIR__ . '/includes/db.php');

// 🔐 ADMIN CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 🗑 DELETE PACKAGE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM trip_plans WHERE id=$id");
    header("Location: manage-packages.php");
    exit();
}

// 🔍 SEARCH
$search = $_GET['search'] ?? '';
$search_sql = $conn->real_escape_string($search);

// 📦 FETCH DATA
$query = "SELECT * FROM trip_plans 
          WHERE plan_name LIKE '%$search_sql%' 
          OR details LIKE '%$search_sql%'
          ORDER BY id ASC"; // ✅ 1 → 2 → 3

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Packages</title>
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
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* ✅ FIXED NAVBAR */
.navbar {
    position: relative;
    top:0;
    left:0;
    width:100%;
    padding:12px 5px;
    backdrop-filter: blur(12px);
    background:rgba(15,23,42,0.8);
    display:flex;
    justify-content:space-between;
    align-items:center;
    z-index:1000;
    flex-wrap:wrap;
}

.navbar .logo {
    font-weight:600;
    font-size:20px;
    white-space:nowrap;
}

.navbar .links {
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    transform: translateX(-30px);
    justify-content:flex-end;
}

.navbar a {
    color:#fff;
    text-decoration:none;
    font-size:14px;
    padding:6px 10px;
    white-space:nowrap;
}

.navbar a:hover {
    color:#38bdf8;
}

/* ✅ MOBILE FIX */
@media(max-width:600px){
    .navbar {
        flex-direction:column;
        align-items:flex-start;
    }

    .navbar .links {
        width:100%;
        margin-top:8px;
        justify-content:flex-start;
    }
}

.container {
    margin-top:120px;
    padding:30px;
    max-width:1200px;
    margin:auto;
}

h2 {
    margin-bottom:15px;
}

input {
    padding:8px;
    border-radius:6px;
    border:none;
    margin:5px 0;
}

.btn {
    padding:6px 12px;
    border:1px solid #38bdf8;
    background:transparent;
    color:#38bdf8;
    border-radius:6px;
    cursor:pointer;
    text-decoration:none;
}

.btn:hover {
    background:#38bdf8;
    color:#000;
}

.btn-danger {
    border:1px solid #ef4444;
    color:#ef4444;
}

.btn-danger:hover {
    background:#ef4444;
    color:#fff;
}

.table-wrapper {
    overflow-x:auto;
}

table {
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th {
    background:rgba(255,255,255,0.1);
    text-align:left;
}

th, td {
    padding:12px;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

tr:hover {
    background: rgba(56,189,248,0.1);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🌍 GlobeTrek</div>
    <div class="links">
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="add-package.php">Add Package</a>
        
    </div>
</div>

<!-- CONTENT -->
<div class="container">

<h2>📦 Manage Packages</h2>

<form method="GET">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by plan name or details...">
    <button class="btn">Search</button>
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

<?php if ($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['plan_name']) ?></td>
        <td><?= $row['place_id'] ?></td>
        <td>₹<?= number_format($row['price'],2) ?></td>
        <td>
            <a class="btn" href="edit-package.php?id=<?= $row['id'] ?>">Edit</a>
            <a class="btn btn-danger" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this package?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="5">No packages found</td>
</tr>
<?php endif; ?>

</table>
</div>

</div>

</body>
</html>