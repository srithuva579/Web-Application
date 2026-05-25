<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

/* GET ID */
$id = intval($_GET['id'] ?? 0);
if (!$id) {
    die("Place not found!");
}

/* FETCH POPULAR PLACE */
$stmt = $conn->prepare("SELECT * FROM popular_places WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$place = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$place) {
    die("No data found!");
}

/* BOOK ACTION (DISABLED FOR NOW) */
if (isset($_POST['book'])) {
    $_SESSION['plan_id'] = $place['id'];
    $_SESSION['persons'] = intval($_POST['persons'] ?? 1);

    header("Location: payment-gateway.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $place['name']; ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:#fff;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    padding:15px 30px;
    background:rgba(0,0,0,0.4);
    backdrop-filter:blur(10px);
}

.header a{
    color:#fff;
    text-decoration:none;
    margin-left:15px;
}

/* CONTAINER */
.container{
    max-width:900px;
    margin:auto;
    padding:30px;
}

/* IMAGE */
img{
    width:100%;
    height:420px;
    object-fit:cover;
    border-radius:18px;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.05);
    padding:25px;
    border-radius:18px;
    margin-top:20px;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:15px;
    padding:12px 30px;
    background:#64748b;
    border:none;
    border-radius:10px;
    color:#fff;
    font-weight:600;
    cursor:not-allowed;
}

/* INPUT */
input{
    padding:10px;
    border-radius:8px;
    border:none;
    width:23px;
    margin-left:10px;
}

/* POPUP */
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
}

.popup-box{
    background:#1e293b;
    padding:25px;
    border-radius:15px;
    text-align:center;
    width:300px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

.popup-box button{
    margin-top:15px;
    padding:8px 15px;
    border:none;
    background:#38bdf8;
    color:#000;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div>🌍 GlobeTrek</div>
    <div>
        <a href="user-dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- CONTENT -->
<div class="container">

    <h1><?php echo $place['name']; ?></h1>

    <img src="<?php echo $place['image']; ?>">

    <div class="card">
        <p><?php echo $place['description']; ?></p>

        <h3>💰 Price: $<?php echo $place['price']; ?></h3>

        <form method="POST">
            <label>Persons:</label>
            <input type="number" name="persons" value="1" min="1" max="10">

            <br>

            <!-- DISABLED BUTTON -->
            <button type="button" class="btn" onclick="showPopup()">
                Book Now 
            </button>
        </form>
    </div>

</div>

<!-- POPUP -->
<div id="popup" class="popup">
    <div class="popup-box">
        <h3>⚠️ Not Available</h3>
        <p>This booking is temporarily disabled.</p>
        <button onclick="closePopup()">OK</button>
    </div>
</div>

<!-- JS -->
<script>
function showPopup(){
    document.getElementById("popup").style.display = "flex";
}

function closePopup(){
    document.getElementById("popup").style.display = "none";
}
</script>

</body>
</html>