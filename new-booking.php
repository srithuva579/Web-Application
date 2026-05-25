<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$location = isset($_GET['location']) ? $_GET['location'] : '';
$min_price = isset($_GET['min_price']) ? $_GET['min_price'] : '';
$max_price = isset($_GET['max_price']) ? $_GET['max_price'] : '';

$sql = "SELECT * FROM places WHERE 1=1";

if($location != ''){
    $sql .= " AND name LIKE '%$location%'";
}

if($min_price != ''){
    $sql .= " AND price >= $min_price";
}

if($max_price != ''){
    $sql .= " AND price <= $max_price";
}

$result = $conn->query($sql);
?>

<?php include('includes/header.php'); ?>

<!-- Page Title -->
<h2 class="title">Place to Book</h2>

<form method="GET" class="filter-form">
    <input type="text" name="location" placeholder="Search location">

    <input type="number" name="min_price" placeholder="Min Price">
    <input type="number" name="max_price" placeholder="Max Price">

    <button type="submit">Search</button>
</form>

<!-- Places Grid -->
<div class="places-grid">
<?php while($place = $result->fetch_assoc()): ?>
    <div class="place-card fade">
        <img src="<?php echo $place['image']; ?>" alt="<?php echo $place['name']; ?>">

        <div class="place-info">
            <h3><?php echo $place['name']; ?></h3>
            <p><?php echo substr($place['description'], 0, 120); ?>...</p>
            <p class="price">$<?php echo $place['price']; ?></p>

            <a href="place-details.php?id=<?php echo urlencode($place['id']); ?>" class="btn">
                View Details →
            </a>
        </div>
    </div>
<?php endwhile; ?>
</div>

<style>

/* ===== BACKGROUND ===== */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #fff;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #0f172a, #020617);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
    overflow-x: hidden;
}

/* Animated gradient */
@keyframes gradientBG {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

/* Glow effect */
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

/* ===== PAGE TITLE ===== */
.title {
    text-align: center;
    margin-top: 50px;
    margin-bottom: 20px;
}

/* ===== GRID ===== */
.places-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* 👈 exactly 4 per row */
    gap: 20px;
    padding: 20px;
    max-width: 1100px; /* 👈 slightly smaller container */
    margin: auto;
}

/* ===== CARD ===== */
.place-card {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid rgba(255,255,255,0.1);
    cursor: pointer;
    position: relative;
}

/* Hover effect: lift + glow */
.place-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 15px 25px rgba(56, 221, 248, 0.4), 0 10px 20px rgba(99, 102, 241, 0.3);
    border-color: rgba(56, 221, 248, 0.6);
}

/* Image zoom on hover */
.place-card img {
    width: 100%;
    height: 160px; /* 👈 reduced from 200px */
    object-fit: cover;
}

.place-card:hover img {
    transform: scale(1.05);
}

/* ===== CARD INFO ===== */
.place-info {
    padding: 15px;
    text-align: center;
}

.place-info h3 {
    margin-bottom: 10px;
}

.place-info p {
    color: #ccc;
    font-size: 14px;
}

/* Price style */
.price {
    margin-top: 8px;
    font-weight: 600;
    color: #38bdf8;
}

/* Button style */
.btn {
    display: inline-block;
    margin-top: 12px;
    padding: 6px 14px;
    font-size: 13px;
    background: transparent;
    color: #38bdf8;
    border: 1px solid #38bdf8;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn:hover {
    background: #38bdf8;
    color: #0f172a;
    transform: scale(1.05);
}

/* ===== FADE-IN ANIMATION ===== */
.fade {
    animation: fadeUp 1s ease forwards;
}

@keyframes fadeUp {
    from { opacity:0; transform: translateY(20px); }
    to { opacity:1; transform: translateY(0); }
}

/* ===== RESPONSIVE ===== */
@media screen and (max-width: 768px) {
    .places-grid {
        gap: 20px;
        padding: 20px;
    }
    .place-card img {
        height: 180px;
    }
}


.filter-form {
    text-align: center;
    margin-top: 20px;
}

.filter-form input {
    padding: 8px;
    margin: 5px;
    border-radius: 16px;
    border: none;
}

.filter-form button {
    padding: 8px 15px;
    background: #38bdf8;
    border: none;
    color: #000;
    border-radius: 6px;
    cursor: pointer;
}

.filter-form button:hover {
    background: #0ea5e9;
}

</style>

<?php include('includes/footer.php'); ?>