<?php
session_start();
include('includes/header.php');
include('includes/db.php');

// 🔐 Check if user is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch current user data
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();
?>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #0f172a;
    color: #fff;
}

/* WRAPPER */
.profile-wrapper {
    display: flex;
    justify-content: center;
    padding: 40px;
}

/* CARD */
.profile-card {
    max-width: 490px;
    width: 100%;
    margin: 50px auto;
    padding: 30px;
    border-radius: 40px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}

/* HEADER */
.profile-card h2 {
    text-align: center;
    margin-bottom: 10px;
}

.profile-card p {
    text-align: center;
    color: #94a3b8;
    margin-bottom: 25px;
}

/* FORM */
.profile-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* INPUT */
.profile-form input {
    padding: 14px;
    border-radius: 10px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.08);
    color: #fff;
}

.profile-form input::placeholder {
    color: #94a3b8;
}

.profile-form input:focus {
    background: rgba(255,255,255,0.15);
}

/* PASSWORD BOX */
.password-box {
    position: relative;
}

.password-box input {
    width: 100%;
    padding-right: 45px;
}

/* HIDE DEFAULT ICON */
input[type="password"]::-webkit-password-toggle-button,
input[type="password"]::-ms-reveal {
    display: none;
}

/* EYE ICON */
.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 16px;
    color: #94a3b8;
}

.toggle-password:hover {
    color: #fff;
}

/* BUTTON (same as profile page) */
.profile-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 48px;
    padding: 0 35px;
    border-radius: 12px;
    background: rgba(255,255,255,0.08);
    color: #fff;
    font-weight: 500;
    border: 1px solid rgba(255,255,255,0.15);
    transition: 0.3s;
    cursor: pointer;
    margin: 15px auto 0;
}

.profile-btn:hover {
    transform: translateY(-3px);
    background: linear-gradient(135deg, #04073e, #0f1010);
    box-shadow: 0 10px 20px rgba(0,0,0,0.4);
}

/* BACK LINK */
.back-btn {
    text-align: center;
    margin-top: 15px;
}

.back-btn a {
    color: #94a3b8;
    text-decoration: none;
}

.back-btn a:hover {
    color: #fff;
}
</style>

<div class="profile-wrapper">
    <div class="profile-card">

        <h2>Change Password 🔒</h2>
        <p>Update your account password</p>

        <form method="POST" class="profile-form">

            <div class="password-box">
                <input type="password" name="current_password" placeholder="Current Password" required>
                <span class="toggle-password" onclick="togglePassword(this)">👁</span>
            </div>

            <div class="password-box">
                <input type="password" name="new_password" placeholder="New Password" required>
                <span class="toggle-password" onclick="togglePassword(this)">👁</span>
            </div>

            <div class="password-box">
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
                <span class="toggle-password" onclick="togglePassword(this)">👁</span>
            </div>

            <button type="submit" name="change" class="profile-btn">
                Update Password
            </button>

        </form>

        

    </div>
</div>



<script>
function togglePassword(el) {
    const input = el.previousElementSibling;
    input.type = input.type === "password" ? "text" : "password";
}
</script>

<?php
if(isset($_POST['change'])){
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Verify current password
    if(!password_verify($current_password, $user['password'])){
        echo "<script>alert('Current password is incorrect!');</script>";
    } 
    elseif($new_password !== $confirm_password){
        echo "<script>alert('New password and confirmation do not match!');</script>";
    } 
    else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password='$hashed_password' WHERE id='$user_id'";
        if($conn->query($sql)){
            echo "<script>
                    alert('Password updated successfully!');
                    window.location='profile.php';
                  </script>";
        } else {
            echo "Error: ".$conn->error;
        }
    }
}
?>

<?php include('includes/footer.php'); ?>