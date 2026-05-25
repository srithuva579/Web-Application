<?php
include('includes/header.php');
include('includes/db.php');
?>

<style>
.hero-register-page {
    height: 100vh;
    background: url('https://i.imgur.com/PM2YNgq.jpeg') center/cover no-repeat;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 0 20px;
}

.hero-register-page::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.55);
}

.hero-register {
    position: relative;
    z-index: 2;
    background: rgba(255,255,255,0.1);
    padding: 30px;
    border-radius: 20px;
    backdrop-filter: blur(12px);
    color: #fff;
    width: 360px;
    display: flex;
    justify-content: center;
    opacity:0;
    animation: fadeInUp 0.9s ease forwards;
}
@keyframes fadeInUp{
    to{
        opacity:1;
        transform: translateY(0);
    }
}
.hero-register form {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

.hero-register input {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.2);
    color: #fff;
}

.hero-register input::placeholder {
    color: #eee;
}

.password-box {
    width: 100%;
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
}

/* Hide browser default password toggle */
input[type="password"]::-webkit-password-toggle-button,
input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear {
    display: none !important;
}

/* BUTTON (same as login) */
.hero-register button {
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
.hero-register button:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 0 20px rgba(14, 165, 233, 0.7),
                0 0 45px rgba(37, 99, 235, 0.5);
}

/* Click effect */
.hero-register button:active {
    transform: scale(0.98);
}

/* Animated light sweep effect */
.hero-register button::before {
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

.hero-register button:hover::before {
    left: 100%;
}


/* LINK (same style as index) */
.hero-register a {
    color: #89cfec; 
    text-decoration: none;
    font-weight: 500;
}

.hero-register a:hover {
    color: #2563eb;
    text-decoration: underline;
}
</style>

<div class="hero-register-page">
    <div class="hero-register">

        <form method="POST">

            <h3>Create Account</h3>

            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone Number" required>

            <div class="password-box">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword()">👁</span>
            </div>

            <button type="submit" name="register">Register</button>

            <p>
                Already have an account?
                <a href="index.php">Login here</a>
            </p>

        </form>

    </div>
</div>

<script>
function togglePassword(){
    let p = document.getElementById("password");
    p.type = (p.type === "password") ? "text" : "password";
}
</script>

<?php
if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // CHECK DUPLICATE
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' OR phone='$phone'");
    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('User already exists');</script>";
        exit();
    }

    // INSERT USER
    $insert = mysqli_query($conn,
        "INSERT INTO users (fullname, username, email, phone, password)
         VALUES ('$fullname', '$username', '$email', '$phone', '$password')"
    );

    if($insert){

        // ADMIN NOTIFICATION
        $title = "New User Registered 👤";
        $message = "$username created a new account";

        mysqli_query($conn,
            "INSERT INTO notifications (title, message, target_role, user_id, is_read, created_at)
             VALUES ('$title', '$message', 'admin', NULL, 0, NOW())"
        );

        echo "<script>
            alert('Registration Successful!');
            window.location='index.php';
        </script>";

    } else {
        echo "<script>alert('Database Error');</script>";
    }
}
?>

<?php include('includes/footer.php'); ?>