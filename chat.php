<?php
session_start();
include('includes/db.php');

$message_sent = false;

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO user_queries (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        $stmt->execute();

        $message_sent = true;
    }
}

include('includes/header.php');
?>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin:0;
}

/* HERO BACKGROUND */
.contact-hero {
    height: 100vh;
    background: url('https://i.imgur.com/PM2YNgq.jpeg') center/cover no-repeat;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
}

.contact-hero::before {
    content: "";
    position: absolute;
    inset:0;
    background: rgba(0,0,0,0.55);
}

/* CONTENT BOX */
.contact-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 500px;
    margin-top: 40px;
    padding: 35px;
    background: rgba(0,0,0,0.25);
    border-radius: 20px;
    backdrop-filter: blur(10px);
}

/* HEADING */
.contact-content h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* INPUTS */
input, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
}

/* BUTTON (COMMON STYLE) */
.dashboard-btn {
    display: block;
    width: 220px;              /* 👈 fixed width */
    height: 50px;
    margin: 10px auto;         /* 👈 centers horizontally */
    border-radius: 12px;
    background: rgba(255,255,255,0.08);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.15);
    backdrop-filter: blur(8px);
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
    text-align: center;
}

.dashboard-btn:hover {
    transform: translateY(-3px);
    background: linear-gradient(135deg, #04073e, #0f1010);
}

.contact-content a {
    text-decoration: none;  /* 👈 removes underline */
}

/* SUCCESS MESSAGE */
.success {
    background: #22c55e;
    color: #ece7e7;
    padding: 10px;
    border-radius: 6px;
    text-align: center;
    margin-bottom: 10px;
    font-weight: bold;
}
</style>

<div class="contact-hero">
    <div class="contact-content">

        <h2>Contact Us</h2>

       

        <form method="POST" onsubmit="return validateForm()">
            <input type="text" name="name" id="name" placeholder="Your Name" required>
            <input type="email" name="email" id="email" placeholder="Your Email" required>
            <textarea name="message" id="message" rows="4" placeholder="Your Message" required></textarea>

            <!-- SEND BUTTON -->
            <button type="submit" name="submit" class="dashboard-btn">Send Message</button>
        </form>

        <!-- VIEW REPLIES BUTTON (SAME STYLE) -->
        <a href="chat-replies.php">
            <button type="button" class="dashboard-btn">View Replies</button>
        </a>

    </div>
</div>

<script>
function validateForm() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let message = document.getElementById("message").value.trim();

    if (name === "" || email === "" || message === "") {
        alert("All fields are required!");
        return false;
    }

    return true;
}


</script>

<?php if ($message_sent): ?>
<script>
    alert("✅ Message sent successfully!");
    window.location.href = "chat-replies.php";
</script>
<?php endif; ?>

<?php include('includes/footer.php'); ?>