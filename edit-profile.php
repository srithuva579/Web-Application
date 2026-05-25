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
    padding: 30px;
    border-radius: 40px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    margin-top: 55px; 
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

.profile-form input {
    
    padding: 14px;
    border-radius: 10px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.08);
    color: #fff;
    font-size: 14px;
}

.profile-form input::placeholder {
    color: #94a3b8;
}

.profile-form input:focus {
    background: rgba(255,255,255,0.15);
}

/* BUTTON */
.profile-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 48px;
    padding: 0px 60px; 
    border-radius: 12px;
    background: rgba(255,255,255,0.08); /* SAME glass */
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    border: 1px solid rgba(255,255,255,0.15);
    transition: 0.3s;
    cursor: pointer;
    width: auto;          /* ❗ NOT full width */
    margin: 15px auto 0;
}

/* EXACT SAME hover */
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

/* RESPONSIVE */
@media (max-width: 768px) {
    .profile-wrapper {
        padding: 20px;
    }
}
</style>

<!-- UI -->
<div class="profile-wrapper">
    <div class="profile-card">

        <h2>Edit Profile ✏️</h2>
        <p>Update your details</p>

        <form method="POST" action="" class="profile-form">

            <input type="text" name="fullname"
                value="<?= htmlspecialchars($user['fullname']) ?>"
                placeholder="Full Name" required>

            <input type="text" name="username"
                value="<?= htmlspecialchars($user['username']) ?>"
                placeholder="Username" required>

            <input type="email" name="email"
                value="<?= htmlspecialchars($user['email']) ?>"
                placeholder="Email" required>

            <input type="text" name="phone"
                value="<?= htmlspecialchars($user['phone']) ?>"
                placeholder="Phone Number"
                pattern="[0-9]{10}"
                title="Enter 10 digit phone number" required>

            <button type="submit" name="update" class="profile-btn">
                Update Profile
            </button>

        </form>

        

    </div>
</div>


<?php
if(isset($_POST['update'])){
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Check if email or phone is used by another user
    $check = $conn->query("SELECT * FROM users WHERE (email='$email' OR phone='$phone') AND id != '$user_id'");
    if($check->num_rows > 0){
        echo "<script>alert('Email or Phone already used by another account!');</script>";
    } else {
        $sql = "UPDATE users SET fullname='$fullname', username='$username', email='$email', phone='$phone' WHERE id='$user_id'";

        if($conn->query($sql)){
            // Redirect to profile.php after alert
            echo "<script>
                    alert('Profile updated successfully!');
                    window.location='profile.php';
                  </script>";
        } else {
            echo "Error: ".$conn->error;
        }
    }
}
?>

<?php include('includes/footer.php'); ?>