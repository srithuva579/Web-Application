<?php
session_start();   //Starts session 
include('includes/db.php');  //Connects database

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {  // check the login role is correct or not
    header("Location: index.php");
    exit();
}
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #0f172a;
    color: #fff;
    display: flex;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    background: #020617;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 25px;
    border-right: 1px solid rgba(255,255,255,0.08);
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 20px;
    color: #38bdf8;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 20px;
    color: #cbd5e1;
    text-decoration: none;
}

.sidebar a:hover {
    background: #0f172a;
    border-left: 3px solid #38bdf8;
}

/* TOP BAR */
.top-bar {
    position: fixed;
    top: 0;
    left: 260px;
    right: 0;
    height: 60px;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 0 20px;
    background: rgba(2, 6, 23, 0.85);
    backdrop-filter: blur(10px);
    z-index: 9999;
}

/* BELL */
.bell {
    position: relative;
    width: 42px;
    height: 42px;
    background: rgba(15, 23, 42, 0.9);
    border: 1px solid rgba(56, 189, 248, 0.4);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #fff;
}

.badge {
    position: absolute;
    top: -5px;
    right: -8px;
    background: red;
    color: white;
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 50%;
}

/* MAIN */
.main {
    margin-left: 260px;
    width: 100%;
    padding: 90px 30px 30px;
}

/* TOP BOX */
.top-box {
    background: rgba(255,255,255,0.05);
    padding: 10px;
    border-radius: 20px;
    margin-bottom: 30px;
    border: 1px solid rgba(255,255,255,0.08);
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(260px,1fr));
    gap: 25px;
    margin-bottom: 30px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.05);
    padding: 15px;
    border-radius: 15px;
    border: 1px solid rgba(255,255,255,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    background: rgba(255,255,255,0.08);
}

/* BUTTONS */
/* BUTTONS */
.btn-group {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}

.btn-outline {
    flex: 1;
    text-align: center;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid #38bdf8;
    color: #38bdf8;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.btn-outline:hover {
    background: #38bdf8;
    color: #0f172a;
}

.btn-primary {
    flex: 1;
    text-align: center;
    padding: 10px;
    border-radius: 10px;
    background: #38bdf8;
    color: #000;
    font-weight: 600;
    text-decoration: none;
}

.btn-primary:hover {
    background: #0ea5e9;
}


/* DROPDOWN */
.dropdown {
    position: fixed;
    top: 70px;
    right: 20px;
    width: 300px;
    background: #020617;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    display: none;
    max-height: 350px;
    overflow-y: auto;
    z-index: 9999;
}

.item {
    padding: 10px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.search-bar {
    display: flex;
    margin: 20px 0px;
    max-width: 800px;
}

.search-bar input {
    flex: 1;
    padding: 10px;
    border-radius: 8px 0 0 8px;
    border: none;
    outline: none;
}

.search-bar button {
    padding: 10px 15px;
    border: none;
    background: #38bdf8;
    color: #000;
    border-radius: 0 8px 8px 0;
    cursor: pointer;
}

.tabs {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.tabs a {
    padding: 8px 16px;
    border-radius: 20px;
    border: 1px solid #38bdf8;
    color: #42c8f5;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.tabs a:hover {
    background: #38bdf8;
    color: #000;
}

</style>

<!-- TOP BAR -->
<div class="top-bar">
    <div class="bell" onclick="toggleNoti()">
        <i class="fa fa-bell"></i>
        <span class="badge" id="count">0</span>
    </div>
</div>

<div class="dropdown" id="notiBox"></div>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🌍 GlobeTrek</h2>
    <a href="user-dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
    <a href="new-booking.php"><i class="fa fa-map"></i> Packages</a>
    <a href="accommodation.php"><i class="fa fa-hotel"></i> Accommodation</a>
    <a href="view-bookings.php"><i class="fa fa-suitcase"></i> My Bookings</a>
    <a href="profile.php"><i class="fa fa-user"></i> Profile</a>
    <a href="contact.php"><i class="fa fa-envelope"></i> Contact</a>
    <a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <div class="top-box">
        <h1>Welcome, <?php echo $_SESSION['username']; ?> 👋</h1>
        <p>Choose your next travel destination ✈</p>
    </div>

    <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search destinations...">
    <button><i class="fa fa-search"></i></button>
</div>

<div class="tabs">
    <a href="recommend.php">Recommended</a>
    <a href="trending.php">Trending</a>
    <a href="popular.php">Most Viewed</a>
</div>



<?php
$sql = "SELECT * FROM places ORDER BY id DESC";  //retrieves data from database and order by latest entries
$result = $conn->query($sql);
?>




<div class="grid" id="placesContainer">

<?php while($place = $result->fetch_assoc()): ?>

<div class="card">
    <img src="<?php echo $place['image']; ?>" style="width:100%;height:170px;border-radius:10px;object-fit:cover;">
    <h3><?php echo $place['name']; ?></h3>
    <p><?php echo substr($place['description'],0,90); ?>...</p>
    <p style="color:#38bdf8;font-weight:600;">$<?php echo $place['price']; ?></p>

    <div class="btn-group">
        <a class="btn-outline" href="place-details.php?id=<?php echo $place['id']; ?>">View</a>
       
    </div>
</div>

<?php endwhile; ?>

</div>
</div>

<!-- JS -->
<script>
function toggleNoti() {
    let box = document.getElementById("notiBox");
    box.style.display = (box.style.display === "block") ? "none" : "block";
}

function loadNotifications() {
    fetch('ajax/get_notifications.php')  //Fetches notifications from server without page reload, Uses AJAX for dynamic updates
    .then(res => res.json())
    .then(data => {

        let box = document.getElementById("notiBox");
        box.innerHTML = "";

        let unread = 0;

        data.forEach(n => {
            if (n.is_read == 0) unread++;

            box.innerHTML += `
                <div class="item">
                    <b>${n.title}</b>
                    <p>${n.message}</p>
                </div>
            `;
        });

        document.getElementById("count").innerText = unread;
    });
}

/* REAL TIME */
setInterval(loadNotifications, 2000);
loadNotifications();
</script>

<script>
const input = document.getElementById("searchInput");

input.addEventListener("keyup", function() {   //Detects user typing
    let query = this.value;   // Triggers live search instantly

    fetch("ajax/search_places.php?q=" + query)  //Sends user input to backend, Filters places dynamically, No page reload required
    .then(res => res.text())
    .then(data => {
        document.getElementById("placesContainer").innerHTML = data;
    });
});
</script>