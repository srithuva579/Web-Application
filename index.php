<?php
session_start();
include('includes/db.php'); // MySQLi connection

error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $selected_role = $_POST['role'] ?? '';

    if (!$selected_role) {
        $message = "Please select a role!";
    } else {

        // Prepare SQL
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            $message = "User not registered!";
        } else {

            $stmt->bind_result($id, $db_username, $db_password, $role);
            $stmt->fetch();

            if (!password_verify($password, $db_password)) {
                $message = "Incorrect password!";
            } elseif ($selected_role !== $role) {
                $message = "Selected role does not match your account!";
            } else {

                // Successful login
                
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $db_username;
                $_SESSION['role'] = $role;

                /* ✅ NOTIFY ADMIN */
                $username = $user['username'];
                $time = date("Y-m-d H:i:s");


                // Redirect based on role
                if ($role === 'admin') {
                    header("Location: admin-dashboard.php");
                } elseif ($role === 'staff') {
                    header("Location: staff-dashboard.php");
                } else {
                    header("Location: user-dashboard.php");
                }
                exit();
            }
        }
    }
}
?>

<?php include('includes/header.php'); ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
}

/* HERO BACKGROUND */
.hero {
    min-height: 100vh;
    background: url('https://i.imgur.com/PM2YNgq.jpeg') center/cover no-repeat;
    position: relative;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    padding: 0 80px;
    gap: 50px;
}

.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.55);
}

.hero-content {
    position: relative;
    color: #fff;
    z-index: 2;
    max-width: 500px;
}

.hero-content h1 {
    font-size: 54px;
    font-weight: 700;
    letter-spacing: 2px;
    color: #ffffff;
}

.hero-content p {
    font-size: 16px;
    line-height: 1.8;
    color: #cbd5e1;
    max-width: 620px;
    margin: 0 auto;
}

/* EXPLORE BUTTON */
.hero-btn {
    padding: 12px 26px;
    border-radius: 8px;
    border: 1px solid #f2f5f8;
    background: transparent;
    color: #f4f4f5;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s ease;
     margin-top: 20px; 
}

.hero-btn:hover {
    background: #051338;
    color: #ffffff;
    border-color: #1e3a8a;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(30,58,138,0.4);
}

/* LOGIN FORM */
.hero-login {
    position: relative;
    z-index: 2;
    background: rgba(255,255,255,0.1);
    padding: 45px 35px;
    border-radius: 20px;
    backdrop-filter: blur(12px);
    color: #fff;
    width: 380px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    opacity: 0;
    animation: fadeIn 1s forwards 0.5s;
    margin-top: 50px;
}

.hero-login form {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 22px;
}

.hero-login h3 {
    width: 100%;
    text-align: center;
    font-size: 30px;
    font-weight: 500;
    margin-bottom: 10px;
}

/* ROLE */
.role-selection {
    display: flex;
    justify-content: space-between;
    width: 100%;
    gap: 10px;
}

.role-option {
    flex: 1;
    padding: 12px 0;
    border-radius: 55px;
    height: 90px; 
    border: 2px solid 135deg, #1f0d47;
    display: flex;
    flex-direction: column;
    align-items: center;
    cursor: pointer;
    transition: 0.3s;
    user-select: none;
}

.role-option:hover {
    border-color: #1f0d47;
}

.role-option.selected {
    border-color: 135deg, #1f0d47;
    background: rgba(255,255,255,0.2);
}

.role-option img {
    width: 40px;
    height: 40px;
    margin-bottom: 5px;
}

.role-option span {
    font-size: 14px;
}

/* INPUTS */
.hero-login input {
    width: 100%;
    padding: 13px 16px;
    border: none;
    border-radius: 10px;
    outline: none;
    font-size: 15px;
    background: rgba(255,255,255,0.2);
    color: #fff;
}

.hero-login input::placeholder {
    color: #eee;
}

.hero-login input:focus {
    background: rgba(255,255,255,0.35);
}

.password-box {
    width: 100%;
    position: relative;
}

.password-box input {
    padding: 13px 45px 13px 16px;
}

/* Hide browser default password toggle */
input[type="password"]::-webkit-password-toggle-button,
input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear {
    display: none !important;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 16px;
    color: #fff;
    opacity: 0.8;
}

/* LOGIN BUTTON (kept same but clean) */
.hero-login button {
    width: 50%;
    padding: 13px;
    border: none;
    border-radius: 999px;

    background: linear-gradient(135deg, #1f0d47, #2563eb);
    color: #ffffff;

    font-weight: 600;
    font-size: 15px;
    letter-spacing: 0.5px;

    cursor: pointer;
    position: relative;
    overflow: hidden;

    box-shadow: 0 0 15px rgba(14, 165, 233, 0.4),
                0 0 30px rgba(37, 99, 235, 0.25);

    transition: all 0.25s ease;
    
}

/* Glow hover effect */
.hero-login button:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 0 20px rgba(14, 165, 233, 0.7),
                0 0 45px rgba(37, 99, 235, 0.5);
}

/* Click effect */
.hero-login button:active {
    transform: scale(0.98);
}

/* Animated light sweep effect */
.hero-login button::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.35),
        transparent
    );
    transition: 0.5s;
}

.hero-login button:hover::before {
    left: 100%;
}

.hero-login a {
    color: #89cfec;   /* light blue (matches your theme) */
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

.hero-login a:hover {
    color: #2563eb;   /* darker blue on hover */
    text-decoration: underline;
}

/* ANIMATION */
@keyframes fadeIn {
    to { opacity: 1; }
}

/* RESPONSIVE */
@media screen and (max-width: 992px) {
    .hero {
        flex-direction: column;
        justify-content: flex-start;
        padding: 40px 20px;
        gap: 30px;
    }

    .hero-content {
        text-align: center;
        max-width: 90%;
    }

    .hero-login {
        width: 90%;
        margin-top: 30px;
        padding: 30px 20px;
    }

    .role-selection {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<div class="hero">

    <div class="container hero-content">
        <h1>SRI LANKA</h1>
        <p>"Explore the soul of Sri Lanka with GlobeTrek Adventures, a journey through tropical beaches, lush forests, ancient cities, and mist-covered highlands. We craft premium travel experiences that combine comfort, safety, and discovery for every traveler"</p>
        <button class="hero-btn" id="exploreBtn">Explore</button>
    </div>

    <div class="hero-login">
        <form method="POST">

            <h3>LOGIN HERE!</h3>

            <?php if ($message): ?>
                <p style="color:red;text-align:center;"><?= $message ?></p>
            <?php endif; ?>

            <div class="role-selection">
                <div class="role-option" data-role="user">
                    <img src="https://img.icons8.com/ios-filled/50/ffffff/user-male-circle.png">
                    <span>User</span>
                </div>

                <div class="role-option" data-role="admin">
                    <img src="https://img.icons8.com/ios-filled/50/ffffff/administrator-male.png">
                    <span>Admin</span>
                </div>

                <div class="role-option" data-role="staff">
                    <img src="https://img.icons8.com/ios-filled/50/ffffff/employee-card.png">
                    <span>Staff</span>
                </div>
            </div>

            <input type="hidden" name="role" id="roleInput">

            <input type="text" name="username" placeholder="Username" required>

            <div class="password-box">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword()">👁</span>
            </div>

            <button type="submit" name="login">Login</button>

            <p>Don’t have an account? <a href="register.php">Register here</a></p>

        </form>
    </div>
</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    password.type = password.type === "password" ? "text" : "password";
}

const roleOptions = document.querySelectorAll('.role-option');
const roleInput = document.getElementById('roleInput');

roleOptions.forEach(option => {
    option.addEventListener('click', () => {
        roleOptions.forEach(o => o.classList.remove('selected'));
        option.classList.add('selected');
        roleInput.value = option.dataset.role;
    });
});

const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

document.getElementById('exploreBtn').addEventListener('click', () => {
    if (!isLoggedIn) {
        alert("Please login to explore!");
    } else {
        window.location.href = "user-dashboard.php";
    }
});
</script>

<?php include('includes/footer.php'); ?>    