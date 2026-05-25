<?php
session_start();
include('includes/db.php');

// 🔐 ADMIN CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$admin_id = $_SESSION['user_id'];

// FETCH CURRENT DATA
$result = $conn->query("SELECT * FROM users WHERE id = $admin_id");
$admin = $result->fetch_assoc();

// UPDATE PROFILE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $username = $conn->real_escape_string($_POST['username']);
    $phone = $conn->real_escape_string($_POST['phone']);

    $update = $conn->query("
        UPDATE users 
        SET fullname='$fullname', email='$email', username='$username', phone='$phone'
        WHERE id=$admin_id
    ");

    if ($update) {
        header("Location: admin-profile.php?updated=1");
        exit();
    } else {
        $error = "Update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
    margin:0;
    font-family: 'Poppins', sans-serif;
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

/* NAVBAR */
.navbar {
    position: fixed;
    width: 100%;
    top: 0;
    left: 0;
    padding: 15px 0px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.7);
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 1000;
    box-sizing: border-box;
}
.navbar a {
    color:#fff;
    text-decoration:none;
    margin-left:20px;
    white-space: nowrap;
}
.navbar a:hover { color:#38bdf8; }

/* CONTAINER */
.container {
    margin-top:45px;
    display:flex;
    justify-content:center;
    padding:40px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.05);
    padding:30px;
    border-radius:20px;
    backdrop-filter: blur(10px);
    box-shadow:0 8px 20px rgba(0,0,0,0.4);

    width:100%;
    max-width:420px;   /* 👈 controls form width nicely */
}

/* TITLE */
h1 {
    text-align:center;
    margin-bottom:20px;
}

/* INPUTS */
.input-group {
    margin:12px 0;
}
.input-group label {
    display:block;
    margin-bottom:5px;
    font-size:14px;
}
.input-group input {
    width:100%;
    padding:10px 12px;
    border-radius:8px;
    border:none;
    outline:none;
    font-size:14px;
    box-sizing:border-box;
}

/* BUTTONS */
.btn-group {
    display:flex;
    justify-content:center;
    gap:15px;
    margin-top:20px;
}

.btn {
    padding: 12px 45px;
    border-radius: 12px;
    background: rgba(255,255,255,0.08);
    color: #38bdf8;
    text-decoration: none;
    font-weight: 500;
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s ease;
    cursor:pointer;
    display:inline-block;
    text-align:center;
    font-size:14px;
}

.btn:hover {
    background: #38bdf8;
    color: #000;
    transform: translateY(-3px);
}

/* ERROR */
.error {
    color:#ff6b6b;
    text-align:center;
    margin-bottom:10px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div style="font-weight:600;">🌍 GlobeTrek</div>
    <div>
        <a href="admin-profile.php">Profile</a>
        <a href="admin-dashboard.php">Dashboard</a>
    </div>
</div>

<!-- FORM -->
<div class="container">
    <div class="card">
        <h1>Edit Profile ✏️</h1>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="fullname" value="<?= htmlspecialchars($admin['fullname']) ?>" required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required>
            </div>

            <div class="input-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($admin['phone']) ?>">
            </div>

            <div class="btn-group">
                <button type="submit" class="btn">Update</button>
                <a href="admin-profile.php" class="btn">Cancel</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>