<?php
session_start();
include(__DIR__ . '/includes/db.php');

// Only staff or admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    header("Location: index.php");
    exit();
}

// Get query ID
if (!isset($_GET['id'])) {
    die('No query ID provided.');
}

$query_id = intval($_GET['id']);
$query_sql = "SELECT * FROM user_queries WHERE id = ?";
$stmt = $conn->prepare($query_sql);
$stmt->bind_param("i", $query_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die('Query not found.');
}

$row = $result->fetch_assoc();
$reply_sent = false;

// Handle reply submission
if (isset($_POST['submit_reply'])) {
    $reply_message = trim($_POST['reply_message']);
    if (!empty($reply_message)) {
        $stmt = $conn->prepare("UPDATE user_queries SET reply=? WHERE id=?");
        $stmt->bind_param("si", $reply_message, $query_id);
        $stmt->execute();
        $reply_sent = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reply to User Query</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
    font-family: Poppins, sans-serif;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    color: #fff;
    margin:0;
    padding:0;
}

.navbar {
    position: fixed;
    width: 100%;
    top:0;
    left:0;
    padding: 20px 0px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.9);
    display: flex;
    transform: translateX(-5px);
    justify-content: space-between;
    z-index: 1000;
}

.navbar a {
    color:#fff;
    text-decoration:none;
    margin-left:12px;
}

.navbar a:hover {
    color:#38bdf8;
}

.container {
    max-width: 700px;
    margin: 120px auto 50px auto;
    padding: 0px 0px;
}

/* Heading */
h2 {
    text-align: center;
    color: #38bdf8;
    margin-bottom: 20px;
}

/* Card style for query details */
.card {
    background: rgba(255,255,255,0.05);
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.card p {
    margin: 6px 0;
}

/* Centered form with moderate width */
form {
    max-width: 670px;
    margin: 0 auto;
}

/* Textarea styling */
form textarea {
    width: 110%;
    max-width: 95%;
    padding: 15px;
    border-radius: 8px;
    border: none;
    margin-bottom: 12px;
    resize: vertical;
    min-height: 120px;
    font-size: 14px;
}

/* Medium size button */
button.dashboard-btn {
    width: 280px;
    display: block;
    margin: 0 auto;
    height: 45px;
    border-radius: 8px;
    background: rgba(255,255,255,0.08);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.15);
    backdrop-filter: blur(8px);
    font-weight: 500;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

button.dashboard-btn:hover {
    transform: translateY(-2px);
    background: linear-gradient(135deg, #04073e, #0f1010);
}

.chat-wrapper {
    position: relative;
    width: 100%;
}

/* KEEP TEXTAREA SAME */
.chat-wrapper textarea {
    width: 100%;
}

/* FORCE ICON INSIDE OVERLAY */
.send-btn {
    position: absolute;
    right: 12px;
    bottom: 12px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: #38bdf8;
    color: #000;
    font-size: 18px;
    cursor: pointer;

    z-index: 999;        /* 👈 VERY IMPORTANT */
    pointer-events: auto;

    display: flex;
    align-items: center;
    justify-content: center;
}

/* make sure textarea doesn't cover button */
.chat-wrapper textarea {
    position: relative;
    z-index: 1;
}
/* SUCCESS MESSAGE */
.success {
    background: #22c55e;
    color: #000;
    padding: 10px;
    border-radius: 6px;
    text-align: center;
    margin-bottom: 10px;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">🌍 GlobeTrek Staff</div>
    <div class="links">
        
        <a href="staff-dashboard.php">Dashboard</a>
        <a href="index.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Reply to User Query</h2>

    <div class="card">
        <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
        <p><strong>Message:</strong> <?= htmlspecialchars($row['message']) ?></p>
        <p><small>Submitted on: <?= $row['created_at'] ?></small></p>
        <?php if(!empty($row['reply'])): ?>
            <p><strong>Previous Reply:</strong> <?= htmlspecialchars($row['reply']) ?></p>
        <?php endif; ?>
    </div>

    <?php if ($reply_sent): ?>
<script>
alert("✅ Reply sent successfully!");
window.location.href = "user-queries.php";
</script>
<?php endif; ?>

    <form method="POST" class="reply-fixed">

    <div class="chat-wrapper">
        <textarea name="reply_message" id="reply_message" rows="5" placeholder="Type your reply here..." required></textarea>

        <button type="submit" name="submit_reply" class="send-btn">➤</button>
    </div>

</form>

<script>
function validateForm() {
    let msg = document.getElementById("reply_message").value.trim();
    if(msg === "") {
        alert("Reply cannot be empty!");
        return false;
    }
    return true;
}

// Auto-hide success message after 3 seconds
setTimeout(() => {
    const msg = document.getElementById("successMsg");
    if (msg) {
        msg.style.transition = "opacity 0.5s ease";
        msg.style.opacity = "0";
        setTimeout(() => { msg.style.display = "none"; }, 500);
    }
}, 3000);
</script>

</body>
</html>