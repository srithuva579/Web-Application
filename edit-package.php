<?php
session_start();
include(__DIR__ . '/includes/db.php');

// 🔐 ADMIN CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 📌 GET PACKAGE ID
if (!isset($_GET['id'])) {
    header("Location: manage-packages.php");
    exit();
}

$id = (int)$_GET['id'];

// 📦 FETCH PACKAGE DATA
$result = $conn->query("SELECT * FROM trip_plans WHERE id=$id");
$package = $result->fetch_assoc();

if (!$package) {
    echo "Package not found!";
    exit();
}

// ✏️ UPDATE PACKAGE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $plan_name = $conn->real_escape_string($_POST['plan_name']);
    $place_id = (int)$_POST['place_id'];
    $details = $conn->real_escape_string($_POST['details']);
    $price = (float)$_POST['price'];

    $conn->query("UPDATE trip_plans 
                  SET plan_name='$plan_name', 
                      place_id=$place_id, 
                      details='$details', 
                      price=$price
                  WHERE id=$id");

    header("Location: manage-packages.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Package</title>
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

.navbar {
    position: fixed;
    top:0;
    left:0;
    width:100%;
    padding:12px 5px;
    backdrop-filter: blur(12px);
    background:rgba(15,23,42,0.8);
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.navbar .logo { font-weight:600; font-size:20px; }
.navbar .links { display:flex; gap:12px; flex-wrap:wrap; }

.navbar a {
    color:#fff;
    text-decoration:none;
    font-size:14px;
    padding:6px 10px;
}

.navbar a:hover { color:#38bdf8; }

.container {
    margin-top:120px;
    padding:30px;
    max-width:600px;
    margin:auto;
}

form {
    background:rgba(255,255,255,0.05);
    padding:20px;
    border-radius:12px;
}

input, textarea {
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:6px;
    border:none;
}

textarea { resize:vertical; height:100px; }

.btn {
    padding:8px 15px;
    border:1px solid #38bdf8;
    background:transparent;
    color:#38bdf8;
    border-radius:6px;
    cursor:pointer;
}

.btn:hover {
    background:#38bdf8;
    color:#000;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🌍 GlobeTrek</div>
    <div class="links">
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="manage-packages.php">Packages</a>
        
    </div>
</div>

<!-- CONTENT -->
<div class="container">

<h2>✏️ Edit Package</h2>

<form method="POST">

    <label>Plan Name</label>
    <input type="text" name="plan_name" value="<?= htmlspecialchars($package['plan_name']) ?>" required>

    <label>Place ID</label>
    <input type="number" name="place_id" value="<?= $package['place_id'] ?>" required>

    <label>Details</label>
    <textarea name="details"><?= htmlspecialchars($package['details']) ?></textarea>

    <label>Price</label>
    <input type="number" step="0.01" name="price" value="<?= $package['price'] ?>" required>

    <button class="btn">Update Package</button>

</form>

</div>

</body>
</html>