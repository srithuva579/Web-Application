<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$place_id = intval($_GET['id'] ?? 0);
if(!$place_id){
    die("Place not found!");
}

// Get place
$stmt = $conn->prepare("SELECT * FROM places WHERE id = ?");
$stmt->bind_param("i", $place_id);
$stmt->execute();
$place = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get plans
$stmt2 = $conn->prepare("SELECT * FROM trip_plans WHERE place_id = ?");
$stmt2->bind_param("i", $place_id);
$stmt2->execute();
$plans = $stmt2->get_result();
$stmt2->close();

$images = explode(',', $place['image']);
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $place['name']; ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* ===== GLOBAL ===== */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #fff;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #0f172a, #020617);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
    overflow-x: hidden;
}

@keyframes gradientBG {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

/* glowing blobs */
body::before, body::after {
    content: "";
    position: fixed;
    border-radius: 50%;
    filter: blur(140px);
    z-index: -1;
}
body::before {
    width: 400px; height: 400px;
    background: #38bdf8;
    top: -100px; left: -100px;
    opacity: 0.2;
}
body::after {
    width: 400px; height: 400px;
    background: #6366f1;
    bottom: -100px; right: -100px;
    opacity: 0.2;
}

/* ===== NAVBAR ===== */
.navbar {
    position: relative;
    width: 100%;
    top: 0;
    left: 0;
    padding: 15px 50px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.5);
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-sizing: border-box;
    z-index: 1000;
    transition: 0.3s;
}

.navbar.scrolled {
    background: rgba(15,23,42,0.9);
    box-shadow: 0 5px 20px rgba(0,0,0,0.4);
}

.nav-links {
    display: flex;
    gap: 25px;
}

.nav-links a {
    color: #fff;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #38bdf8;
}

/* ===== SLIDER (PARALLAX) ===== */
.place-slider {
    margin-top: 70px;
    position: relative;
    height: 420px;
    overflow: hidden;
}

.slide {
    position: absolute;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: 1s;
}

.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scale(1.1);
}

/* parallax effect */
.slide.active img {
    animation: zoom 6s ease;
}

@keyframes zoom {
    from { transform: scale(1.2); }
    to { transform: scale(1); }
}

.slide.active {
    opacity: 1;
}

/* overlay */
.overlay {
    position: absolute;
    bottom: 40px;
    left: 60px;
}

.overlay h1 {
    font-size: 42px;
}

/* ===== CONTENT ===== */
.container {
    max-width: 1000px;
    margin: auto;
    padding: 30px;
}

/* fade animation */
.fade {
    animation: fadeUp 1s ease forwards;
}

@keyframes fadeUp {
    from { opacity:0; transform: translateY(20px); }
    to { opacity:1; transform: translateY(0); }
}

/* description */
.desc {
    color: #ccc;
    margin-bottom: 20px;
}

/* info cards */
.info-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px,1fr));
    gap: 15px;
    margin: 30px 0;
}

.info-box {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(10px);
    padding: 15px;
    border-radius: 12px;
    text-align: center;
}

/* rating */
.rating-box {
    font-size: 26px;
    color: gold;
    margin-bottom: 25px;
    text-align: center;
}

/* plans */
.plans {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    gap: 20px;
}

.plan-card {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 15px;
    transition: 0.3s;
    border: 1px solid rgba(255,255,255,0.1);
}

.plan-card:hover {
    transform: translateY(-5px);
}

/* button (clean) */
.btn {
    padding: 6px 14px;
    font-size: 13px;
    background: transparent;
    color: #38bdf8;
    border: 1px solid #38bdf8;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    background: #38bdf8;
    color: #0f172a;
}

/* plan bottom */
.plan-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar" id="navbar">
    <div>🌍 GlobeTrek</div>
    <div class="nav-links">
        <a href="user-dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- SLIDER -->
<div class="place-slider">
    <?php foreach($images as $index => $img): ?>
        <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>">
            <img src="<?php echo $img; ?>">
        </div>
    <?php endforeach; ?>

    <div class="overlay">
        <h1><?php echo $place['name']; ?></h1>
    </div>
</div>

<!-- CONTENT -->
<div class="container fade">

    <p class="desc"><?php echo $place['description']; ?></p>

    <div class="info-cards">
        <div class="info-box">
            <h4>📍 Location</h4>
            <p><?php echo $place['location']; ?></p>
        </div>

        <div class="info-box">
            <h4>💰 Price</h4>
            <p>$<?php echo $place['price']; ?></p>
        </div>

        <div class="info-box">
            <h4>🕒 Duration</h4>
            <p>3 Days / 2 Nights</p>
        </div>

        <div class="info-box">
            <h4>👥 People</h4>
            <p>2–10 Guests</p>
        </div>
    </div>

    <div class="rating-box">
        ⭐⭐⭐⭐⭐ <span style="font-size:14px;color:#ccc;">(4.8 / 5 Excellent)</span>
    </div>

    <h3>Available Trip Plans</h3>

    <div class="plans">
        <?php while($plan = $plans->fetch_assoc()): ?>
            <div class="plan-card fade">
                <h4><?php echo $plan['plan_name']; ?></h4>
                <p><?php echo $plan['details']; ?></p>

                <div class="plan-bottom">
    <span>$<?php echo $plan['price']; ?></span>

    <form method="POST" action="book-trip.php" style="display:flex; gap:5px; align-items:center;">
        <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">

        <input type="number" name="persons" value="1" min="1" max="10" 
               style="width:50px; padding:4px; border-radius:6px; border:1px solid #38bdf8;">

        <button type="submit" class="btn">Book</button>
    </form>
</div>
        <?php endwhile; ?>
    </div>

</div>

<!-- JS -->
<script>

// slider
const slides = document.querySelectorAll('.slide');
let current = 0;

setInterval(() => {
    slides[current].classList.remove('active');
    current = (current + 1) % slides.length;
    slides[current].classList.add('active');
}, 3000);

// navbar scroll shadow
window.addEventListener("scroll", function(){
    let navbar = document.getElementById("navbar");
    if(window.scrollY > 50){
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

</script>

</body>
</html>