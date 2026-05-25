<?php
session_start();
include('includes/db.php');

/* FIX: allow trending OR plan */
if (!isset($_SESSION['user_id']) || (!isset($_SESSION['plan_id']) && !isset($_SESSION['trending_id']))) {
    header("Location: index.php");
    exit();
}

$plan_id = $_SESSION['plan_id'] ?? null;
$trending_id = $_SESSION['trending_id'] ?? null;
$persons = $_SESSION['persons'] ?? 1;
$user_id = $_SESSION['user_id'];

$plan = null;

/* =========================
   1. NORMAL + RECOMMENDED
========================= */
if ($plan_id) {

    $stmt = $conn->prepare("SELECT * FROM trip_plans WHERE id=?");
    $stmt->bind_param("i", $plan_id);
    $stmt->execute();
    $plan = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$plan) {
        $stmt = $conn->prepare("SELECT * FROM recommended_places WHERE id=?");
        $stmt->bind_param("i", $plan_id);
        $stmt->execute();
        $plan = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

/* =========================
   2. TRENDING FIX
========================= */
elseif ($trending_id) {

    $stmt = $conn->prepare("SELECT * FROM trending_places WHERE id=?");
    $stmt->bind_param("i", $trending_id);
    $stmt->execute();
    $plan = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

/* FINAL CHECK */
if (!$plan) {
    die("Invalid booking reference.");
}

$total = $plan['price'] * $persons;

/* =========================
   PAYMENT PROCESS
========================= */
if (isset($_POST['pay'])) {

    $card = $_POST['card'];
    $expiry = $_POST['expiry'];
    $cvv = $_POST['cvv'];

    $plan_id_db = $plan_id ?? $trending_id; // works for both

    /* PAYMENT */
    $stmt = $conn->prepare("
        INSERT INTO payments (user_id, plan_id, persons, card_number, expiry, cvv, amount)
        VALUES (?,?,?,?,?,?,?)
    ");
    $stmt->bind_param("iiisssd", $user_id, $plan_id_db, $persons, $card, $expiry, $cvv, $total);
    $stmt->execute();
    $stmt->close();

    /* BOOKING */
    $stmt2 = $conn->prepare("
        INSERT INTO bookings (user_id, plan_id, persons, total_price)
        VALUES (?,?,?,?)
    ");
    $stmt2->bind_param("iiid", $user_id, $plan_id_db, $persons, $total);
    $stmt2->execute();

    $booking_id = $stmt2->insert_id;
    $stmt2->close();

    include('includes/notification.php');

    sendNotification(
        $conn,
        "New Booking Received 🆕",
        "Booking ID: " . $booking_id,
        ['admin','staff'],
        'booking'
    );

    /* CLEAR SESSION */
    unset($_SESSION['plan_id']);
    unset($_SESSION['trending_id']);
    unset($_SESSION['persons']);

    echo "<script>
        alert('Payment Successful!');
        window.location='user-dashboard.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #0f172a;
    color: #fff;
}

.header {
    display: flex;
    justify-content: space-between;
    padding: 15px 40px;
    background: rgba(2,6,23,0.9);
}

.logo {
    color: #38bdf8;
    font-weight: 600;
}

.nav-links a {
    color: #cbd5e1;
    margin-left: 15px;
    text-decoration: none;
}

.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: calc(100vh - 60px);
}

.payment-card {
    width: 400px;
    background: rgba(255,255,255,0.04);
    padding: 35px;
    border-radius: 18px;
    text-align: center;
}

.payment-card input {
    width: 85%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    background: rgba(255,255,255,0.05);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.15);
}

.pay-btn {
    width: 60%;
    padding: 10px;
    margin-top: 15px;
    border-radius: 10px;
    background: linear-gradient(135deg, #38bdf8, #2563eb);
    border: none;
    color: #fff;
    font-weight: 600;
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">🌍 GlobeTrek</div>
    <div class="nav-links">
        <a href="user-dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="payment-card">

        <h3>💳 Payment</h3>

        <p><b>Name:</b> <?= $plan['name'] ?? $plan['plan_name'] ?? 'Unknown'; ?></p>
        <p><b>Persons:</b> <?= $persons; ?></p>
        <p><b>Total:</b> $<?= $total; ?></p>

        <form method="POST">
            <input type="text" name="card" placeholder="Card Number" required>
            <input type="text" name="expiry" placeholder="MM/YY" required>
            <input type="text" name="cvv" placeholder="CVV" required>

            <button type="submit" name="pay" class="pay-btn">Pay Now</button>
        </form>

    </div>
</div>

</body>
</html>