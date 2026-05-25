<?php
session_start();
include(__DIR__ . '/includes/db.php');

// Only staff or admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    header("Location: index.php");
    exit();
}

// Check if package ID is provided
if (!isset($_GET['id'])) {
    die('<p style="color:red; text-align:center; font-weight:bold;">No package ID provided</p>');
}

$id = (int)$_GET['id'];

// Fetch package details
$stmt = $conn->prepare("SELECT * FROM trip_plans WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('<p style="color:red; text-align:center; font-weight:bold;">Package not found</p>');
}

$package = $result->fetch_assoc();

// Handle update form submission
if (isset($_POST['update_package'])) {
    $plan_name = $_POST['plan_name'];
    $place_id = $_POST['place_id'];
    $price = $_POST['price'];
    $details = $_POST['details'];

    $stmt = $conn->prepare("UPDATE trip_plans SET plan_name=?, place_id=?, price=?, details=? WHERE id=?");
    $stmt->bind_param("siisi", $plan_name, $place_id, $price, $details, $id);
    $stmt->execute();

    // Show alert and redirect using JS
    echo "<script>
        alert('Package updated successfully!');
        window.location.href='update-packages.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Package - Staff</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<style>
body {
    font-family: Poppins, sans-serif;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    color: #fff;
    margin:0;
    padding:0;
}

.navbar {
    position: fixed;
    width: 100%;
    top:0;
    left:0;
    padding: 20px 0px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.9);
    display: flex;
    justify-content: space-between;
    z-index: 1000;
}

.navbar a {
    color:#fff;
    text-decoration:none;
    margin-left:12px;
}

.navbar a:hover {
    color:#38bdf8;
}

.container {
    max-width: 650px;
    margin: 120px auto;
    padding: 20px ;
    background: rgba(255,255,255,0.05);
    border-radius: 12px;
}

h2 {
    text-align: center;
    color: #38bdf8;
    margin-bottom: 20px;
}

input, textarea {
    width: 85%;              /* reduce length */
    padding: 10px;
    margin: 8px auto;        /* center horizontally */
    border-radius: 6px;
    border: none;

    display: block;
}

label {
    display: block;
    width: 85%;
    margin: 10px auto 5px;
    font-size: 14px;
    color: #cbd5e1;
}

/* Buttons same size and font */
.button-group {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 20px;
}

button.btn, a.btn {
    width: 190px;              /* shorter width */
    padding: 10px 0;           /* smaller height */
    
    display: inline-flex;
    align-items: center;
    justify-content: center;

    border: 1px solid #38bdf8;
    border-radius: 10px;      /* pill shape */
    background: transparent;
    color: #38bdf8;

    font-family: Poppins, sans-serif;  /* IMPORTANT */
    font-size: 14px;                   /* SAME SIZE */
    font-weight: 600;
    line-height: 1; 
    cursor: pointer;
    text-decoration: none;

    transition: 0.3s;
}

button.btn:hover, a.btn:hover {
    background: #38bdf8;
    color: #000;
}

button.btn-danger, a.btn-danger {
    border: 1px solid #ef4444;
    color: #ef4444;
    font-weight: 600;
    font-size: 16px; /* same font-size */
}

button.btn-danger:hover, a.btn-danger:hover {
    background: #ef4444;
    color: #fff;
}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">🌍 GlobeTrek Staff</div>
    <div class="links">
        <a href="staff-dashboard.php">Dashboard</a>
        <a href="index.php">Logout</a>
    </div>
</div>

<div class="container">
<h2>Edit Package</h2>

<form method="POST">
    <label>Plan Name</label>
    <input type="text" name="plan_name" value="<?= htmlspecialchars($package['plan_name']) ?>" required>

    <label>Place ID</label>
    <input type="number" name="place_id" value="<?= $package['place_id'] ?>" required>

    <label>Price</label>
    <input type="number" step="0.01" name="price" value="<?= $package['price'] ?>" required>

    <label>Details</label>
    <textarea name="details" rows="4" required><?= htmlspecialchars($package['details']) ?></textarea>

    <div class="button-group">
        <button type="submit" name="update_package" class="btn">Update Package</button>
        <a href="update-packages.php" class="btn btn-danger">Cancel</a>
    </div>
</form>
</div>

</body>
</html>