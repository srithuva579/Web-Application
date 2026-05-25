<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Fetch trending places
$sql = "SELECT * FROM trending_places ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Trending Places</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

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

/* CONTAINER */
.container{
    padding:30px;
}

/* GRID */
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
}

.card img{
    width:100%;
    height:170px;
    object-fit:cover;
}

.card-content{
    padding:12px;
}

.card h3{
    margin:0;
    font-size:15px;
}

.card p{
    margin:6px 0;
    font-size:13px;
    color:#cbd5e1;
}

.price{
    color:#38bdf8;
    font-weight:600;
}

/* BUTTON */
.btn{
    display:block;
    text-align:center;
    margin-top:10px;
    padding:8px;
    border-radius:8px;
    border:1px solid #38bdf8;
    color:#38bdf8;
    text-decoration:none;
    font-size:13px;
    transition:0.3s;
}

.btn:hover{
    background:#38bdf8;
    color:#0f172a;
}

/* HOVER EFFECT */
.card:hover{
    transform:translateY(-5px);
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

<h2>🔥 Trending Places</h2>

<div class="grid">

<?php while($row = $result->fetch_assoc()): ?>

<div class="card">

    <img src="<?php echo $row['image']; ?>">

    <div class="card-content">

        <h3><?php echo $row['name']; ?></h3>

        <p><?php echo substr($row['description'],0,90); ?>...</p>

        <p class="price">$<?php echo $row['price']; ?></p>

        <!-- FIXED LINK -->
        <a class="btn" href="trending-details.php?id=<?php echo $row['id']; ?>">
            View Details
        </a>

    </div>

</div>

<?php endwhile; ?>

</div>
</div>

</body>
</html>