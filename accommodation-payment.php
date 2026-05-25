<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id']) || !isset($_GET['days']) || !isset($_GET['total'])) {
    die("Invalid request");
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id']);
$days = intval($_GET['days']);
$total = floatval($_GET['total']);

/* GET ACCOMMODATION */
$stmt = $conn->prepare("SELECT * FROM accommodation WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Place not found");
}

/* PAYMENT SUBMIT */
if (isset($_POST['pay'])) {

    $card = $_POST['card'];
    $cvv = $_POST['cvv'];
    $expiry = $_POST['expiry'];

    // SIMPLE VALIDATION
    if (empty($card) || empty($cvv) || empty($expiry)) {
        $error = "Please fill all payment details";
    } else {

        $status = "paid";

        /* ✅ FIXED: INSERT INTO BOOKING TABLE (NOT accommodation) */
        $stmt = $conn->prepare("
            INSERT INTO accommodation_bookings 
            (user_id, place_id, place_name, location, days, price_per_day, total_price, payment_status, image)
            VALUES (?,?,?,?,?,?,?,?,?)
        ");

        $stmt->bind_param(
            "iissiddss",
            $user_id,
            $data['id'],
            $data['place_name'],
            $data['location'],
            $days,
            $data['price_per_day'],
            $total,
            $status,
            $data['image']
        );

        $stmt->execute();

        header("Location: accommodation.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>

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

.top-nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
}

.top-nav .logo{
    font-size:20px;
    font-weight:600;
}

.top-nav a{
    color:#fff;
    text-decoration:none;
    margin-left:20px;
    font-size:14px;
}

.top-nav a:hover{
    color:#38bdf8;
}

.container{
    max-width:500px;
    margin:50px auto;
    background:rgba(255,255,255,0.06);
    padding:25px;
    border-radius:15px;
    border:1px solid rgba(255,255,255,0.1);
}

input{
    width: 80%;              /* smaller width */
    padding: 10px;
    margin-top: 10px;
    border-radius: 8px;
    border: none;

    display: block;
    margin-left: auto;
    margin-right: auto;      /* center */
}

/* BUTTON STYLE */
button{
    width: 55%;              /* shorter button */
    padding: 12px;
    margin-top: 20px;

    background:#38bdf8;
    border:none;
    border-radius: 10px;    /* pill shape */
    cursor:pointer;
    font-weight:600;

    display: block;
    margin-left: auto;
    margin-right: auto;      /* center */
}

button:hover{
    background:#0ea5e9;
}

.error{
    color:red;
}
</style>
</head>

<body>

<div class="top-nav">
    <div class="logo">🌍 GlobeTrek</div>
    <div>
        <a href="user-dashboard.php">Dashboard</a>
        <a href="contact.php">Contact</a>
    </div>
</div>

<div class="container">

<h2>💳 Payment</h2>

<p><b><?= $data['place_name'] ?></b></p>
<p>Days: <?= $days ?></p>
<p>Total: $<?= $total ?></p>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

    <input type="text" name="card" placeholder="Card Number">
    <input type="text" name="expiry" placeholder="MM/YY">
    <input type="text" name="cvv" placeholder="CVV">

    <button type="submit" name="pay">Pay Now</button>

</form>

</div>

</body>
</html>