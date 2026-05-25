<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

/* HANDLE BOOK NOW CLICK */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $_SESSION['trending_id'] = $_POST['trending_id'];
    $_SESSION['persons'] = $_POST['persons'];

    header("Location: payment-gateway.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
if(!$id){
    die("Place not found!");
}

/* GET TRENDING PLACE */
$stmt = $conn->prepare("SELECT * FROM trending_places WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$place = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$place){
    die("No data found!");
}

/* images */
$images = explode(',', $place['image'] ?? '');
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $place['name']; ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #fff;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #0f172a, #020617);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
}

@keyframes gradientBG {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

.navbar {
    width: 100%;
    padding: 15px 0px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.5);
    display: flex;
    justify-content: space-between;
}

.nav-links a {
    color: #fff;
    margin-left: 20px;
    text-decoration: none;
}

.nav-links a:hover {
    color: #38bdf8;
}

.place-slider {
    margin-top: 70px;
    height: 420px;
    position: relative;
    overflow: hidden;
}

.slide {
    position: absolute;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: 1s;
}

.slide.active {
    opacity: 1;
}

.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.overlay {
    position: absolute;
    bottom: 40px;
    left: 60px;
}

.overlay h1 {
    font-size: 42px;
}

.container {
    max-width: 1000px;
    margin: auto;
    padding: 30px;
}

.desc {
    color: #ccc;
    margin-bottom: 20px;
}

.info-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px,1fr));
    gap: 15px;
    margin: 30px 0;
}

.info-box {
    background: rgba(255,255,255,0.06);
    padding: 15px;
    border-radius: 12px;
    text-align: center;
}

.btn {
    padding: 6px 14px;
    font-size: 13px;
    background: transparent;
    color: #38bdf8;
    border: 1px solid #38bdf8;
    border-radius: 6px;
    cursor: pointer;
}

.btn:hover {
    background: #38bdf8;
    color: #0f172a;
}

.plan-card {
    background: rgba(255,255,255,0.06);
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 15px;
}

.plan-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>
</head>

<body>

<div class="navbar">
    <div>🌍 GlobeTrek</div>
    <div class="nav-links">
        <a href="user-dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="place-slider">
    <?php foreach($images as $i => $img): ?>
        <div class="slide <?php echo $i == 0 ? 'active' : ''; ?>">
            <img src="<?php echo $img; ?>">
        </div>
    <?php endforeach; ?>

    <div class="overlay">
        <h1><?php echo $place['name']; ?></h1>
    </div>
</div>

<div class="container">

    <p class="desc"><?php echo $place['description']; ?></p>

    <div class="info-cards">
        <div class="info-box">
            <h4>📍 Location</h4>
            <p>Not specified</p>
        </div>

        <div class="info-box">
            <h4>💰 Price</h4>
            <p>$<?php echo $place['price']; ?></p>
        </div>

        <div class="info-box">
            <h4>🔥 Status</h4>
            <p>Trending</p>
        </div>
    </div>

    <h3>Book This Trending Place</h3>

    <div class="plan-card">

        <div class="plan-bottom">
            <span><b>$<?php echo $place['price']; ?></b></span>

            <!-- FIXED FORM -->
            <form method="POST" action="set-session-trending.php">
    <input type="hidden" name="trending_id" value="<?php echo $place['id']; ?>">

    <input type="number" name="persons" value="1" min="1" max="10"
        style="width:60px; padding:5px;">

    <button type="submit" class="btn">Book Now</button>
</form>

        </div>

    </div>

</div>

</body>
</html>