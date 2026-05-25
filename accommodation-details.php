<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Invalid accommodation");
}

$id = intval($_GET['id']);

/* GET ACCOMMODATION */
$stmt = $conn->prepare("SELECT * FROM accommodation WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Accommodation not found");
}

/* GET REVIEWS */
$reviewStmt = $conn->prepare("
    SELECT r.*, u.username 
    FROM accommodation_reviews r
    LEFT JOIN users u ON r.user_id = u.id
    WHERE r.accommodation_id=?
    ORDER BY r.created_at DESC
");

$reviewStmt->bind_param("i", $id);
$reviewStmt->execute();

$resultReviews = $reviewStmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Accommodation Details</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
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

/* TOP NAV */
.top-nav{
    position:relative;
    top:0;
    left:0;
    right:0;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 25px;
    background:rgba(0,0,0,0.15);
    backdrop-filter:blur(8px);
    font-family:Arial, sans-serif;
    z-index:1000;
}

.top-nav .logo{
    font-size:18px;
    font-weight:600;
}

.top-nav a{
    color:#fff;
    text-decoration:none;
    margin-left:15px;
    font-size:14px;
}

.top-nav a:hover{
    color:#38bdf8;
}

/* CONTAINER */
.container{
    max-width:1000px;
    margin:auto;
    padding:40px 20px;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.06);
    border-radius:15px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.1);
}

.card img{
    width:100%;
    height:350px;
    object-fit:cover;
}

.content{
    padding:20px;
}

/* REVIEWS */
.reviews{
    max-height:180px;
    overflow-y:auto;
    padding:10px;
    background:rgba(255,255,255,0.05);
    border-radius:10px;
    margin-top:10px;
}

.review-item{
    padding:8px;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

.review-item b{
    color:#38bdf8;
}

/* STARS */
.stars{
    color:gold;
}

/* BOOK */
.book-box{
    margin-top:20px;
    padding:15px;
    background:rgba(255,255,255,0.05);
    border-radius:10px;
}

input{
    padding:8px;
    border-radius:8px;
    border:none;
    width:120px;
}

.btn{
    display:inline-block;
    padding:10px 18px;
    background:#38bdf8;
    color:#000;
    border-radius:8px;
    text-decoration:none;
    margin-top:10px;
}
</style>
</head>

<body>

<!-- TOP NAV -->
<div class="top-nav">
    <div class="logo">🌍 GlobeTrek</div>
    <div>
        <a href="user-dashboard.php">Dashboard</a>
        <a href="contact.php">Contact</a>
    </div>
</div>

<div class="container">

<div class="card">

<img src="<?= $data['image'] ?>" alt="">

<div class="content">

<h2><?= $data['place_name'] ?></h2>

<p>📍 <?= $data['location'] ?></p>
<p>💰 $<?= $data['price_per_day'] ?> per day</p>

<p class="stars">⭐⭐⭐⭐☆ (4.2)</p>

<!-- REVIEWS -->
<h3>Reviews</h3>
<div class="reviews">

<?php
$hasReviews = false;

while ($r = $resultReviews->fetch_assoc()):
    $hasReviews = true;
?>
    <div class="review-item">
        <b><?= htmlspecialchars($r['username'] ?? 'User') ?></b><br>
        <?= htmlspecialchars($r['review']) ?><br>
        <small>⭐ <?= $r['rating'] ?>/5</small>
    </div>
<?php endwhile; ?>

<?php if (!$hasReviews): ?>
    <p>No reviews yet</p>
<?php endif; ?>

</div>

<!-- BOOK -->
<div class="book-box">

<h3>Book Now</h3>

<label>Days:</label>
<input type="number" id="days" value="1" min="1" oninput="calc()">

<p>Total: $<span id="total"><?= $data['price_per_day'] ?></span></p>

<a id="btn"
   class="btn"
   href="accommodation-payment.php?id=<?= $data['id'] ?>&days=1&total=<?= $data['price_per_day'] ?>">
   Book Now
</a>

</div>

</div>
</div>

</div>

<script>
let price = <?= $data['price_per_day'] ?>;

function calc(){
    let d = document.getElementById("days").value;
    if(d < 1) d = 1;

    let total = d * price;

    document.getElementById("total").innerText = total;

    document.getElementById("btn").href =
        "accommodation-payment.php?id=<?= $data['id'] ?>&days=" + d + "&total=" + total;
}
</script>

</body>
</html>