<?php
session_start();
include(__DIR__ . '/includes/db.php');

// Only staff/admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch current info
$sql = "SELECT fullname, username, email, phone FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();

$message = '';

if (isset($_POST['submit'])) {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if ($fullname && $username && $email) {
        $update = "UPDATE users SET fullname = ?, username = ?, email = ?, phone = ? WHERE id = ?";
        $stmt = $conn->prepare($update);
        $stmt->bind_param("ssssi", $fullname, $username, $email, $phone, $user_id);

        if ($stmt->execute()) {
            $message = "Profile updated successfully!";
            $staff['fullname'] = $fullname;
            $staff['username'] = $username;
            $staff['email'] = $email;
            $staff['phone'] = $phone;
        } else {
            $message = "Error updating profile!";
        }
    } else {
        $message = "Please fill all required fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile</title>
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


/* NAVBAR */
.navbar {
    position: fixed;
    width: 100%;
    top: 0;
    left: 0;
    padding: 20px;
    backdrop-filter: blur(12px);
    background: rgba(15,23,42,0.9);
    display: flex;
    transform: translateX(-30px);
    justify-content: space-between;
    z-index: 1000;
}

.navbar a {
    color: #fff;
    text-decoration: none;
    margin-left: 12px;
}

.navbar a:hover {
    color: #38bdf8;
}

/* WRAPPER */
.wrapper {
    display: flex;
    justify-content: center;
    padding: 120px 20px 40px;
}

/* CARD */
.card {
    max-width: 450px;
    width: 100%;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}

/* HEADER */
.card h2 {
    text-align: center;
    color: #38bdf8;
    margin-bottom: 20px;
}

/* FORM */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.form-group input {
    padding: 12px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.15);
    background: rgba(255,255,255,0.05);
    color: #fff;
    font-size: 14px;
}

.form-group input::placeholder {
    color: #94a3b8;
}

.form-group input:focus {
    outline: none;
    background: rgba(255,255,255,0.1);
}

/* BUTTON */
.btn {
    margin: 20px auto 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 45px;
    padding: 0 35px;
    border-radius: 12px;
    background: rgba(255,255,255,0.08);
    color: #f9fafb;
    border: 1px solid rgba(255,255,255,0.2);
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: #38bdf8;
    color: #000;
    transform: translateY(-3px);
}

/* MESSAGE */
.message {
    text-align: center;
    margin-bottom: 15px;
    color: #4ade80;
}

/* BACK */
.back {
    text-align: center;
    margin-top: 15px;
}

.back a {
    color: #94a3b8;
    text-decoration: none;
}

.back a:hover {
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
    <div class="logo">🌍 GlobeTrek Staff</div>
    <div>
        <a href="staff-dashboard.php">Dashboard</a>
        <a href="staff-profile.php">Profile</a>
        <a href="index.php">Logout</a>
    </div>
</div>

<div class="wrapper">

    <div class="card">
        <h2>Edit Profile ✏️</h2>

        <?php if($message): ?>
            <p class="message" id="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" class="form-group">

            <input type="text" name="fullname"
                placeholder="Full Name"
                value="<?= htmlspecialchars($staff['fullname']) ?>" required>

            <input type="text" name="username"
                placeholder="Username"
                value="<?= htmlspecialchars($staff['username']) ?>" required>

            <input type="email" name="email"
                placeholder="Email"
                value="<?= htmlspecialchars($staff['email']) ?>" required>

            <input type="tel" name="phone"
                placeholder="Phone"
                value="<?= htmlspecialchars($staff['phone']) ?>">

            <button type="submit" name="submit" class="btn">
                Update Profile
            </button>

        </form>

        

    </div>

</div>

<script>
// Fade out message
setTimeout(function() {
    var msg = document.getElementById('message');
    if(msg){
        var fade = setInterval(function () {
            if (!msg.style.opacity) msg.style.opacity = 1;
            if (msg.style.opacity > 0) {
                msg.style.opacity -= 0.05;
            } else {
                clearInterval(fade);
                msg.style.display = 'none';
            }
        }, 50);
    }
}, 3000);
</script>

</body>
</html>