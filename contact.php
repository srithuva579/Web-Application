<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

include('includes/header.php'); // your header
?>

<div class="dashboard-hero">
    <div class="dashboard-content">
        <h1>Contact / FAQ</h1>
        <p>We’re here to help! Click a question to see the answer.</p>

        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">How do I make a booking?</div>
                <div class="faq-answer">Go to 'New Booking' in the dashboard and fill out the booking form.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Can I cancel a booking?</div>
                <div class="faq-answer">Yes, you can cancel through 'View Booked Packages' before the start date.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">How do I contact support?</div>
                <div class="faq-answer">Click the chat icon at the bottom-right to start a live chat with us.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Do you offer group discounts?</div>
                <div class="faq-answer">Yes, group discounts are available for 5 or more people. Contact us via chat for details.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">What payment methods are accepted?</div>
                <div class="faq-answer">We accept credit/debit cards, PayPal, and bank transfers.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Can I modify my booking dates?</div>
                <div class="faq-answer">Yes, modifications are allowed depending on availability. Use 'View Booked Packages' or chat with support.</div>
            </div>
        </div>
    </div>

    <!-- Floating chat icon -->
    <a href="chat.php" class="chat-icon" title="Chat with us">💬</a>
</div>

<style>
.dashboard-hero {
    min-height: 100vh;
    background: url('https://i.imgur.com/PM2YNgq.jpeg') center/cover no-repeat;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-align: center;
    padding: 20px;
}

.dashboard-hero::before {
    content: "";
    position: absolute;
    inset:0;
    background: rgba(0,0,0,0.55);
}

.dashboard-content {
    position: relative;
    z-index: 2;
    max-width: 600px;
    width: 100%;
    padding: 25px;
    background: rgba(0,0,0,0.25);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    text-align: left;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.dashboard-content h1 {
    font-size: 32px;
    margin-bottom: 15px;
    text-align: center;
}

.faq-container {
    margin-top: 20px;
    max-height: 400px;
    overflow-y: auto;
    padding-right: 5px;
}

.faq-item {
    margin-bottom: 10px;
    border-radius: 10px;
    background: rgba(255,255,255,0.05);
    padding: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.faq-item:hover {
    background: rgba(255,255,255,0.1);
}

.faq-question {
    font-weight: 600;
}

.faq-answer {
    margin-top: 8px;
    display: none;
    color: #ddd;
    font-size: 14px;
}

.chat-icon {
    position: fixed;
    bottom: 30px;
    right: 30px;
    font-size: 40px;
    background: #0f1010;
    color: #fff;
    padding: 12px;
    border-radius: 50%;
    text-decoration: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.4);
    transition: all 0.3s ease;
}

.chat-icon:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
}

@media screen and (max-width: 768px) {
    .dashboard-content {
        padding: 20px;
    }

    .dashboard-content h1 {
        font-size: 26px;
    }

    .faq-container {
        max-height: 300px;
    }
}
</style>

<script>
// FAQ toggle
document.querySelectorAll('.faq-item').forEach(item => {
    item.addEventListener('click', () => {
        const answer = item.querySelector('.faq-answer');
        answer.style.display = (answer.style.display === 'block') ? 'none' : 'block';
    });
});
</script>

<?php include('includes/footer.php'); ?>