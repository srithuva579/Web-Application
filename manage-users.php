<?php
session_start();
include(__DIR__ . '/includes/db.php');

// 🔐 Admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 📊 STATS
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$total_admins = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='admin'")->fetch_assoc()['total'];
$total_staff = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='staff'")->fetch_assoc()['total'];

// 🔍 SEARCH
$search = $_GET['search'] ?? '';
$search_sql = $conn->real_escape_string($search);

// ✅ ONLY USERS (HIDE ADMIN + STAFF)
$query = "SELECT * FROM users 
          WHERE (username LIKE '%$search_sql%' 
          OR email LIKE '%$search_sql%')
          AND role = 'user'";

$result = $conn->query($query);

// ➕ ADD USER
if (isset($_POST['add_user'])) {
    $u = $_POST['username'];
    $e = $_POST['email'];
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $r = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users(username,email,password,role) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$u,$e,$p,$r);
    $stmt->execute();

    header("Location: manage-users.php");
}

// ✏️ UPDATE ROLE
if (isset($_POST['update_role'])) {
    $id = $_POST['user_id'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si",$role,$id);
    $stmt->execute();

    header("Location: manage-users.php");
}

// 🔐 RESET PASSWORD
if (isset($_POST['reset_password'])) {
    $id = $_POST['user_id'];
    $new = password_hash("123456", PASSWORD_DEFAULT);

    $conn->query("UPDATE users SET password='$new' WHERE id=$id");
    header("Location: manage-users.php");
}

// ❌ DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    if ($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
    }
    header("Location: manage-users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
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

.navbar {
    position: relative;
    width: 100%;
    top: 0;
    left: 0;
    padding: 15px 40px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.7);
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-sizing: border-box;
    z-index: 1000;
    min-height: 70px;
}

.navbar a {
    color: #fff;
    text-decoration: none;
    margin-left: 20px;
    font-size: 14px;
}

.navbar a:hover {
    color: #38bdf8;
}

.container {
    margin-top: 40px;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
}

.stats {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.card {
    background: rgba(255,255,255,0.06);
    padding: 20px;
    border-radius: 12px;
}

input, select {
    padding: 8px;
    border-radius: 6px;
    border: none;
    margin: 5px;
}

.btn {
    padding: 6px 12px;
    border: 1px solid #38bdf8;
    background: transparent;
    color: #38bdf8;
    border-radius: 6px;
    cursor: pointer;
}

.btn:hover {
    background: #38bdf8;
    color: #000;
}

/* ✅ RESET + DELETE SAME SIZE STYLE */
.btn-reset,
.btn-danger {
    width: 95px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
    box-sizing: border-box;
    padding: 0 10px;   /* keeps good spacing */
}

/* 🔵 RESET BUTTON */
.btn-reset {
    border: 1px solid #38bdf8;
    background: transparent;
    color: #38bdf8;
}

.btn-reset:hover {
    background: #38bdf8;
    color: #000;
}

/* 🔴 DELETE BUTTON */
.btn-danger {
    border: 1px solid #ef4444;
    background: transparent;
    color: #ef4444;
}

.btn-danger:hover {
    background: #ef4444;
    color: #fff;
}
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
}

th {
    background: rgba(255,255,255,0.1);
    text-align: left;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
</style>
</head>

<body>

<div class="navbar">
    <div style="font-weight:600; font-size:18px;">🌍 GlobeTrek</div>
    <div style="display:flex; align-items:center;">
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="index.php">Logout</a>
    </div>
</div>

<div class="container">

<h2>👤 Manage Users</h2>

<div class="stats">
    <div class="card">Users: <?= $total_users ?></div>
    
</div>

<form method="GET">
    <input type="text" name="search" value="<?= $search ?>" placeholder="Search...">
    <button class="btn">Search</button>
</form>

<h3>Add User</h3>
<form method="POST" style="display:flex; flex-wrap:wrap;">
    <input name="username" placeholder="Username" required>
    <input name="email" placeholder="Email" required>
    <input name="password" placeholder="Password" required>

    <select name="role">
        <option>user</option>
        <option>admin</option>
        <option>staff</option>
    </select>

    <button name="add_user" class="btn">Add</button>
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

<td>
<form method="POST" style="display:flex;">
<input type="hidden" name="user_id" value="<?= $row['id'] ?>">
<select name="role">
<option selected>user</option>
</select>
<button name="update_role" class="btn">✔</button>
</form>
</td>

<td>
<form method="POST" style="display:inline;">
<input type="hidden" name="user_id" value="<?= $row['id'] ?>">
<button name="reset_password" class="btn-reset">Reset</button>
</form>

<a href="?delete=<?= $row['id'] ?>" 
   class="btn-danger"
   onclick="return confirm('⚠ Are you sure you want to delete this user?');">
   Delete
</a>

</td>

</tr>
<?php endwhile; ?>

</table>
</div>

</div>

</body>
</html>