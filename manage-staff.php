<?php
session_start();
include(__DIR__ . '/includes/db.php');

// 🔐 Admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 📊 STATS
$total_staff = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='staff'")->fetch_assoc()['total'];

$total_admin = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='admin'")
->fetch_assoc()['total'];

// 🔍 SEARCH
$search = $_GET['search'] ?? '';
$search_sql = $conn->real_escape_string($search);

$query = "SELECT * FROM users 
          WHERE role='staff' AND (
          username LIKE '%$search_sql%' 
          OR email LIKE '%$search_sql%')";

$result = $conn->query($query);

$query_admin = "SELECT * FROM users WHERE role='admin' AND (
username LIKE '%$search_sql%' 
OR email LIKE '%$search_sql%')";

$result_admin = $conn->query($query_admin);

// ➕ ADD STAFF
if (isset($_POST['add_staff'])) {
    $u = $_POST['username'];
    $e = $_POST['email'];
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $r = 'staff';

    $stmt = $conn->prepare("INSERT INTO users(username,email,password,role) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$u,$e,$p,$r);
    $stmt->execute();

    header("Location: manage-staff.php");
}

// 🔐 RESET PASSWORD (Option A — Show alert)
if (isset($_POST['reset_password'])) {
    $id = $_POST['user_id'];
    $new = password_hash("123456", PASSWORD_DEFAULT);

    $conn->query("UPDATE users SET password='$new' WHERE id=$id");

    // Show alert after reset
    echo "<script>alert('Password has been reset to 123456 successfully'); window.location='manage-staff.php';</script>";
    exit();
}

// ❌ DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    if ($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
    }
    header("Location: manage-staff.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Staff</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
/* ===== BACKGROUND ===== */
body {
    margin:0;
    font-family:Poppins;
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
    top: 0;
    left: 0;
    padding: 25px 1px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.9);

    display: flex;
    justify-content: space-between;
    align-items: center;

    z-index: 1000;
}

.navbar .logo {
    font-size: 18px;
    font-weight: 600;
}

.navbar .links {
    display: flex;
    gap: 8px;
    transform: translateX(-30px);
}

.navbar a {
    color: #fff;
    text-decoration: none;
    font-size: 15px;
    padding: 4px 6px;
    white-space: nowrap;
}

.navbar a:hover {
    color: #38bdf8;
}

@media (max-width: 400px) {
    .navbar {
        flex-direction: column;
        align-items: flex-start;
    }
    .navbar .links {
        margin-top: 6px;
        
    }
}

/* ===== CONTAINER ===== */
.container {
    margin-top: 70px;
    padding: 25px;
    max-width: 1200px;
    margin:auto;
}

.stats {
    display: flex;
    gap: 12px;
    margin: 20px 0;

    flex-wrap: wrap;
    justify-content: flex-start;
    align-items: center;
}

.stats .card {
    width: 140px;        /* 👈 smaller width */
    height: 80px;        /* 👈 smaller height */

    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 12px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 13px;
    font-weight: 500;

    text-align: center;

    flex-shrink: 0;
}

/* FIXED SQUARE CARDS */
.card {
    width: 180px;
    height: 100px;

    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 12px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 15px;
    font-weight: 500;

    text-align: center;

    flex-shrink: 0; /* IMPORTANT: stops squeezing */
}
/* INPUT */
input {
    padding: 8px;
    border-radius: 6px;
    border: none;
    margin: 5px;
}

/* BUTTON */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border: 1px solid #38bdf8;
    background: transparent;
    color: #38bdf8;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    line-height: 1.2;
    min-width: 70px;
    box-sizing: border-box;
}

.btn:hover {
    background: #38bdf8;
    color: #000;
}

/* ===== RESET BUTTON ===== */
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border: 1px solid #38bdf8;
    background: transparent;
    color: #38bdf8;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    line-height: 1.2;
    min-width: 80px;
    height: 34px;
    box-sizing: border-box;
}

.btn-reset:hover {
    background: #38bdf8;
    color: #000;
}

/* ===== DELETE BUTTON (RED OUTLINE) ===== */
.btn-danger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border: 1px solid #ef4444;
    background: transparent;
    color: #ef4444;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;   /* removes underline */
    font-size: 14px;
    line-height: 1.2;
    min-width: 80px;
    height: 34px;
    box-sizing: border-box;
}

.btn-danger:hover {
    background: #ef4444;
    color: #fff;
}

/* TABLE */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    text-align: left;
    word-wrap: break-word;
}

th {
    background: rgba(255,255,255,0.1);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🌍 GlobeTrek</div>
    <div class="links">
        <a href="index.php">Logout</a>
        <a href="admin-dashboard.php">Dashboard</a>
    </div>
</div>

<div class="container">

<h2>👨‍💼 Staff Management</h2>

<div class="stats">
    <div class="card">
        Total Staff: <?= $total_staff ?>
    </div>

    <div class="card">
        Total Admins: <?= $total_admin ?>
    </div>
</div>

<!-- SEARCH -->
<form method="GET">
    <input type="text" name="search" value="<?= $search ?>" placeholder="Search staff...">
    <button class="btn">Search</button>
</form>

<!-- ADD STAFF -->
<h3>Add Staff</h3>
<form method="POST">
    <input name="username" placeholder="Username" required>
    <input name="email" placeholder="Email" required>
    <input name="password" placeholder="Password" required>
    <button name="add_staff" class="btn">Add Staff</button>
</form>

<br>

<div class="table-wrapper">
<table>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['role'] ?></td>
<td>
<form method="POST" style="display:inline;">
<input type="hidden" name="user_id" value="<?= $row['id'] ?>">
<button name="reset_password" class="btn-reset">Reset</button>
</form>

<?php if($row['id'] != $_SESSION['user_id']): ?>
<a href="?delete=<?= $row['id'] ?>" class="btn-danger" onclick="return confirm('Delete?')">
    Delete
</a>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>

</table>
</div>

<h3>Admins</h3>

<div class="table-wrapper">
<table>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th>
</tr>

<?php while($row = $result_admin->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['role'] ?></td>

<td>
<!-- DISABLED BUTTONS -->
<button class="btn-reset" disabled style="opacity:0.5; cursor:not-allowed;">
Reset
</button>

<button class="btn-danger" disabled style="opacity:0.5; cursor:not-allowed;">
Delete
</button>
</td>

</tr>
<?php endwhile; ?>

</table>
</div>



</div>

</body>
</html>