<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

/* ===== FEEDBACK POPUP CONTROL ===== */
$today = date("Y-m-d");

if (!isset($_SESSION['feedback_date'])) {
    $_SESSION['feedback_date'] = $today;
    $_SESSION['feedback_count'] = 0;
}

/* reset next day */
if ($_SESSION['feedback_date'] != $today) {
    $_SESSION['feedback_date'] = $today;
    $_SESSION['feedback_count'] = 0;
}

/* show popup only if less than 3 times */
$showFeedback = false;

if ($_SESSION['feedback_count'] < 3) {
    $showFeedback = true;
    $_SESSION['feedback_count']++;
}

// Get recommended places
$sql = "SELECT * FROM recommended_places ORDER BY is_trending DESC, id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Recommended Places</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:Poppins;
    background:#0f172a;
    color:#fff;
}

/* HEADER */
.header{
    padding:15px 30px;
    background:#020617;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header a{
    color:#fff;
    text-decoration:none;
    margin-left:15px;
}

.header a:hover{
    color:#38bdf8;
}

/* GRID */
.container{
    padding:30px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:18px;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;

    display:flex;
    flex-direction:column;
}

/* IMAGE - BIGGER */
.card img{
    width:100%;
    height:170px;   /* 👈 increased image size */
    object-fit:cover;
}

/* CONTENT - COMPACT */
.card-content{
    padding:10px 12px;
    display:flex;
    flex-direction:column;
    gap:6px;
}

/* TEXT CLEAN */
.card h3{
    margin:0;
    font-size:15px;
}

.card p{
    margin:0;
    font-size:12.5px;
    color:#cbd5e1;
    line-height:1.3;
}

/* PRICE */
.card .price{
    color:#38bdf8;
    font-weight:600;
    font-size:13px;
}

/* HOVER */
.card:hover{
    transform:translateY(-5px);
}

.card img{
    width:100%;
    height:160px;
    object-fit:cover;
}

.card-content{
    padding:15px;
}

.btn-group{
    display:flex;
    gap:8px;
    margin-top:10px;
}

/* PRIMARY BUTTON (VIEW / BOOK) */
.btn-primary{
    flex:1;
    text-align:center;
    padding:8px 10px;
    border-radius:8px;
    background:linear-gradient(135deg,#38bdf8,#0ea5e9);
    color:#0f172a;
    font-weight:600;
    font-size:13px;
    text-decoration:none;
    transition:0.3s;
    border:none;
}

/* OUTLINE BUTTON */
.btn-outline{
    flex:1;
    text-align:center;
    padding:8px 10px;
    border-radius:8px;
    border:1px solid #38bdf8;
    color:#38bdf8;
    text-decoration:none;
    font-weight:600;
    font-size:13px;
    transition:0.3s;
    background:transparent;
}

/* HOVER EFFECT */
.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(56,189,248,0.3);
}

.btn-outline:hover{
    background:#38bdf8;
    color:#0f172a;
    transform:translateY(-2px);
}

.popup{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.7);
    justify-content:center;
    align-items:center;
    z-index:999;
}

.popup-box{
    background:#1e293b;
    padding:25px;
    border-radius:15px;
    text-align:center;
    width:300px;
}

.stars i{
    font-size:22px;
    color:#64748b;
    cursor:pointer;
    margin:5px;
}

.stars i:hover{
    color:gold;
}

.popup-box button{
    margin-top:15px;
    padding:8px 15px;
    border:none;
    background:#38bdf8;
    border-radius:8px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="header">
    <div>🌍 GlobeTrek</div>
    <div>
        <a href="user-dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

<h2>✨ Recommended For You</h2>

<div class="grid">

<?php while($row = $result->fetch_assoc()): ?>

<div class="card">

    <img src="<?php echo $row['image']; ?>">

    <div class="card-content">

        <h3><?php echo $row['name']; ?></h3>

        <p><?php echo substr($row['description'],0,90); ?>...</p>

        <p style="color:#38bdf8;">$<?php echo $row['price']; ?></p>

        <?php if($row['is_trending']) { ?>
            <p style="color:orange;">🔥 Trending</p>
        <?php } ?>

       <div class="btn-group">
    <a class="btn-outline" href="recommend-details.php?id=<?php echo $row['id']; ?>">
    View Details
</a>
    
</div>

    </div>

</div>

<?php endwhile; ?>

</div>
</div>

<div id="feedbackPopup" class="popup">
    <div class="popup-box">
        <h3>⭐ Your Feedback</h3>
        <p>How do you like our recommendations?</p>

        <div class="stars">
            <i class="fa fa-star" onclick="rate(1)"></i>
            <i class="fa fa-star" onclick="rate(2)"></i>
            <i class="fa fa-star" onclick="rate(3)"></i>
            <i class="fa fa-star" onclick="rate(4)"></i>
            <i class="fa fa-star" onclick="rate(5)"></i>
        </div>

        <button onclick="closePopup()">Skip</button>
    </div>
</div>

<script>
function rate(star){
    alert("Thanks! You rated " + star + " ⭐");
    closePopup();
}

function closePopup(){
    document.getElementById("feedbackPopup").style.display = "none";
}

/* AUTO SHOW */
<?php if($showFeedback): ?>
window.onload = function(){
    setTimeout(() => {
        document.getElementById("feedbackPopup").style.display = "flex";
    }, 1500);
}
<?php endif; ?>
</script>

</body>
</html>