<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* GET BOOKINGS */
$stmt = $conn->prepare("
    SELECT * FROM accommodation_bookings 
    WHERE user_id = ?
    ORDER BY created_at DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

<style>
body{
    margin:0;
    font-family:Poppins, sans-serif;
    background: linear-gradient(-45deg,#0f172a,#1e293b,#020617);
    background-size:400% 400%;
    animation:bg 10s ease infinite;
    color:#fff;
}

/* BACKGROUND ANIMATION */
@keyframes bg{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* NAVBAR */
.top-nav{
    position: fixed;
    top: 0;
    width: 100%;
    padding: 12px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(255,255,255,0.03);
    backdrop-filter: blur(10px);
    z-index: 1000;
    box-sizing: border-box;
}

.logo{
    font-size:18px;
    font-weight:bold;
}

.top-nav a{
    color:#fff;
    text-decoration:none;
    margin-left:20px;
    font-size:14px;
    padding:6px 10px;
    border-radius:8px;
    transition:0.3s;
}

.top-nav a:hover{
    background:rgba(56,189,248,0.15);
    color:#38bdf8;
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:100px auto 40px;
    padding:20px;
}

h2{
    margin-bottom:20px;
}

/* 🔥 FIXED GRID (MAIN FIX) */
.grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap:20px;
    justify-content:center;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
    border-color:#38bdf8;
}

/* IMAGE */
.card img{
    width:100%;
    height:160px;
    object-fit:cover;
}

/* CONTENT */
.content{
    padding:12px;
}

.content h3{
    margin:0;
    font-size:16px;
}

.meta{
    font-size:13px;
    opacity:0.8;
    margin-top:5px;
}

.price{
    margin-top:8px;
    color:#38bdf8;
    font-weight:bold;
}

.badge{
    display:inline-block;
    margin-top:8px;
    padding:4px 10px;
    font-size:12px;
    border-radius:20px;
    background:#22c55e;
}

/* EMPTY STATE */
.empty{
    text-align:center;
    margin-top:80px;
    opacity:0.7;
}

/* RESPONSIVE */
@media(max-width:600px){
    .grid{
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- NAV -->
<div class="top-nav">
    <div class="logo">🌍 GlobeTrek</div>

    <div>
        <a href="user-dashboard.php">Dashboard</a>
        <a href="accommodation.php">Back</a>
    </div>
</div>

<div class="container">

<h2>📦 My Bookings</h2>

<?php if ($result->num_rows == 0): ?>

    <div class="empty">
        <h3>No bookings yet 😢</h3>
        <p>Start booking your dream stays!</p>
    </div>

<?php else: ?>

<div class="grid">

<?php while($row = $result->fetch_assoc()): ?>

    <div class="card">

        <img src="<?= htmlspecialchars($row['image']) ?>" alt="hotel">

        <div class="content">

            <h3><?= $row['place_name'] ?></h3>

            <div class="meta">
                📍 <?= $row['location'] ?><br>
                📅 <?= $row['days'] ?> Days
            </div>

            <div class="price">
                💰 $<?= $row['total_price'] ?>
            </div>

            <span class="badge">
                <?= strtoupper($row['payment_status']) ?>
            </span>

        </div>

    </div>

<?php endwhile; ?>

</div>

<?php endif; ?>

</div>

</body>
</html>