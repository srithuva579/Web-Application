<?php
session_start();
include(__DIR__ . '/includes/db.php');

// Only staff or admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    header("Location: index.php");
    exit();
}

// Fetch user queries
$sql = "SELECT * FROM user_queries ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Queries</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #fff;
    background: linear-gradient(-45deg, #0f172a, #1e293b, #020617);
    background-size: 400% 400%;
    animation: gradientBG 10s ease infinite;
}


.navbar {
    display: flex;
    position: relative;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background: rgba(15,23,42,0.9);
}

.nav-links {
    display: flex;
    gap: 20px;
}

.right-links {
    display: flex;
    gap: 12px;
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
    max-width: 700px;   /* reduced width */
    margin: 100px auto; /* slightly tighter spacing */
    padding: 15px;
}

h2 {
    text-align: center;
    color: #38bdf8;
    margin-bottom: 20px;
}

/* Card style for queries */
.card {
    background: rgba(255,255,255,0.05);
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.card p {
    margin: 6px 0;
}

/* Reply preview */
.reply-preview {
    background: rgba(56, 189, 248, 0.1);
    padding: 10px;
    border-radius: 8px;
    font-size: 14px;
    margin-top: 8px;
    color: #38bdf8;
}

/* Buttons */
.button-group {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}

button.btn, a.btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 0;
    border: 1px solid #38bdf8;
    border-radius: 6px;
    background: transparent;
    color: #38bdf8;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
}

button.btn:hover, a.btn:hover {
    background: #38bdf8;
    color: #000;
}

a.btn-danger {
    border: 1px solid #ef4444;
    color: #ef4444;
}

a.btn-danger:hover {
    background: #ef4444;
    color: #fff;
}

/* animation */
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">🌍 GlobeTrek</div>
    <div class="links">
        <a href="staff-dashboard.php">Dashboard</a>
        <a href="index.php">Logout</a>
    </div>
</div>

<div class="container">
<h2>User Queries</h2>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
            <p><strong>Message:</strong> <?= htmlspecialchars($row['message']) ?></p>
            <p><small>Submitted on: <?= $row['created_at'] ?></small></p>

            <?php if (!empty($row['reply'])): ?>
                <div class="reply-preview">
                    <strong>Reply:</strong> <?= htmlspecialchars($row['reply']) ?>
                </div>
            <?php endif; ?>

            <div class="button-group">
                <a href="reply-query.php?id=<?= $row['id'] ?>" class="btn">Reply</a>
                <a href="delete-query.php?id=<?= $row['id'] ?>" class="btn btn-danger"
                   onclick="return confirm('Are you sure you want to delete this query?')">
                   Delete
                </a>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center;">No queries found.</p>
<?php endif; ?>

</div>

</body>
</html>