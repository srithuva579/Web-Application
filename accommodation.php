<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

/* FILTERS */
$location = $_GET['location'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

$sql = "SELECT * FROM accommodation WHERE 1=1";

if ($location != '') {
    $sql .= " AND location LIKE '%$location%'";
}

if ($min_price != '') {
    $sql .= " AND price_per_day >= $min_price";
}

if ($max_price != '') {
    $sql .= " AND price_per_day <= $max_price";
}

$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Accommodation</title>

<style>

/* ================= BODY ================= */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #fff;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    background-size: 400% 400%;
    animation: bg 10s ease infinite;
}

/* BACKGROUND ANIMATION */
@keyframes bg {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

/* ================= TOP NAV (TRANSPARENT) ================= */
.top-nav {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    padding: 15px 0;

    display: flex;
    justify-content: space-between;
    align-items: center;

    background: transparent;
    z-index: 1000;
}

.top-nav .logo {
    font-size: 18px;
    font-weight: bold;
}

.top-nav .menu {
    display: flex;
    gap: 20px;
}

/* 🔥 FIX MENU ALIGNMENT */
.top-nav .menu {
    display: flex;
    align-items: center;   /* 👈 important */
    gap: 10px;
}

/* 🔥 FIX ALL LINKS SAME HEIGHT */
.top-nav .menu a {
    display: flex;
    align-items: center;
    justify-content: center;

    height: 36px;          /* 👈 equal height */
    padding: 0 12px;

    color: #fff;
    text-decoration: none;
    font-size: 14px;

    border-radius: 8px;
    transition: 0.3s;
}

.top-nav .menu a {
    color: #fff;
    text-decoration: none;
    font-size: 14px;
}

.top-nav .menu a:hover {
    color: #38bdf8;
}

/* prevent overlap */
.main {
    padding-top: 80px;
}

/* ================= TITLE + SEARCH ================= */
.title {
    text-align: center;
    margin-top: 20px;
}

.filter-form {
    text-align: center;
    margin-top: 15px;
}

.filter-form input {
    padding: 8px;
    margin: 5px;
    border-radius: 10px;
    border: none;
}

.filter-form button {
    padding: 8px 15px;
    background: #38bdf8;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

/* ================= GRID ================= */
.places-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    padding: 20px;
    max-width: 1200px;
    margin: auto;
}

/* ================= CARD ================= */
.place-card {
    background: rgba(255,255,255,0.06);
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.1);
    transition: 0.3s;
}

.place-card:hover {
    transform: translateY(-6px);
}

/* IMAGE */
.place-card img {
    width: 100%;
    height: 140px;
    object-fit: cover;
}

/* INFO */
.place-info {
    padding: 10px;
    text-align: center;
}

.place-info h3 {
    font-size: 14px;
    margin: 5px 0;
}

.place-info p {
    font-size: 12px;
    color: #ccc;
}

.price {
    color: #38bdf8;
    font-weight: bold;
    margin: 5px 0;
}

/* BUTTON */
.btn {
    display: inline-block;
    padding: 6px 10px;
    font-size: 12px;
    border: 1px solid #38bdf8;
    color: #38bdf8;
    border-radius: 6px;
    text-decoration: none;
}

.btn:hover {
    background: #38bdf8;
    color: #000;
}

.fade {
    animation: fadeUp 0.8s ease;
}

@keyframes fadeUp {
    from {opacity: 0; transform: translateY(10px);}
    to {opacity: 1; transform: translateY(0);}
}

</style>
</head>

<body>

<!-- TOP NAV -->
<div class="top-nav">
    <div class="logo">🌍 GlobeTrek</div>

    <div class="menu">
        <a href="user-dashboard.php">Dashboard</a>
        <a href="my-bookings.php"> My Bookings</a>
        <a href="contact.php">Contact</a>
    </div>
</div>

<div class="main">

<h2 class="title">🏨 Accommodation</h2>

<!-- SEARCH -->
<form method="GET" class="filter-form">
    <input type="text" name="location" placeholder="Search location" value="<?= $location ?>">
    <input type="number" name="min_price" placeholder="Min Price" value="<?= $min_price ?>">
    <input type="number" name="max_price" placeholder="Max Price" value="<?= $max_price ?>">
    <button type="submit">Search</button>
</form>

<!-- GRID -->
<div class="places-grid">

<?php while ($row = $result->fetch_assoc()): ?>

    <div class="place-card fade">

        <img src="<?= $row['image'] ?>" alt="hotel">

        <div class="place-info">

            <h3><?= $row['place_name'] ?></h3>

            <p>📍 <?= $row['location'] ?></p>

            <p class="price">
                $<?= $row['price_per_day'] ?> / day
            </p>

            <a class="btn" href="accommodation-details.php?id=<?= $row['id'] ?>">
                View Details →
            </a>

        </div>

    </div>

<?php endwhile; ?>

</div>
</div>

</body>
</html>