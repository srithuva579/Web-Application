<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['username'];

// Handle user reply
if (isset($_POST['reply_submit'])) {
    $message_id = intval($_POST['message_id']);
    $user_reply = trim($_POST['user_reply']);
    if (!empty($user_reply)) {
        $stmt = $conn->prepare("UPDATE user_queries 
            SET reply = CONCAT(IFNULL(reply,''), ?) 
            WHERE id = ?");
        $reply_text = "\nUser: " . $user_reply;
        $stmt->bind_param("si", $reply_text, $message_id);
        $stmt->execute();
    }
}

// Fetch messages
$stmt = $conn->prepare("SELECT id, name, email, message, reply, created_at 
                        FROM user_queries 
                        WHERE name = ? 
                        ORDER BY created_at DESC");
$stmt->bind_param("s", $user_name);
$stmt->execute();
$result = $stmt->get_result();

$chats = [];
while ($row = $result->fetch_assoc()) {
    $row['created_at'] = date('d M Y, h:i A', strtotime($row['created_at']));
    $chats[] = $row;
}

include('includes/header.php');
?>

<style>
body { font-family: 'Poppins', sans-serif; margin:0; }

/* HERO */
.contact-hero {
    min-height: 100vh;
    background: url('https://i.imgur.com/PM2YNgq.jpeg') center/cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
}

.contact-hero::before {
    content:"";
    position:absolute;
    inset:0;
    background: rgba(0,0,0,0.55);
}

/* CONTAINER */
.contact-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 500px;
    height: 80vh;
    display: flex;
    flex-direction: column;
    background: rgba(0,0,0,0.25);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    padding: 20px;
}

/* TITLE */
.contact-content h2 {
    color: #fff;
    text-align: center;
    margin-bottom: 10px;
}

/* CHAT SCROLL AREA */
.chat-box {
    flex: 1;
    overflow-y: auto;
    padding-right: 5px;
}

/* MESSAGE ROW */
.message-row {
    display: flex;
    margin-bottom: 8px;
}

/* USER MESSAGE */
.message-row.user {
    justify-content: flex-end;
}

.message-row.user .bubble {
    background: #2c295b;
    color: #fff;
    align-self: flex-end;
}

/* STAFF MESSAGE */
.message-row.staff {
    justify-content: flex-start;
}

.message-row.staff .bubble {
    background: rgba(255,255,255,0.15);
    color: #fff;
}

/* BUBBLE */
.bubble {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 12px;
    font-size: 14px;
    max-width: 75%;
    word-wrap: break-word;
}

/* TIME */
.time {
    font-size: 10px;
    opacity: 0.6;
    margin-top: 2px;
    color: #ccc;
}

/* FIXED REPLY AREA */
.reply-fixed {
    display: flex;
    gap: 6px;
    margin-top: 10px;
}

/* TEXTAREA */
.reply-fixed textarea {
    flex: 1;
    padding: 10px;
    border-radius: 10px;
    border: none;
    font-size: 14px;
    resize: none;
    background: rgba(255,255,255,0.08);
    color: #fff;
}

/* SEND BUTTON */
.send-btn {
    width: 45px;
    height: 45px;
    border-radius: 50%; /* 👈 circle */
    border: none;
    background: rgba(255,255,255,0.08);
    color: #38bdf8;
    cursor: pointer;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.3s;
}

.send-btn:hover {
    background: #38bdf8;
    color: #000;
    transform: scale(1.1);
}

/* BACK BUTTON */
.back-btn {
    width: 100%;
    border-radius: 12px;
    padding: 10px;
    border: none;
    margin-top: 10px;
    background: rgba(255,255,255,0.08);
    color: #fff;
    cursor: pointer;
    font-weight: 500;
    transition: 0.3s;
}

.back-btn:hover {
    background: linear-gradient(135deg, #04073e, #0f1010);
}
</style>

<div class="contact-hero">
    <div class="contact-content">
        <h2>My Chat</h2>

        <div class="chat-box">
            <?php if (count($chats) === 0): ?>
                <p style="color:white; text-align:center;">No messages yet</p>
            <?php else: ?>
                <?php foreach ($chats as $chat): ?>
                    <!-- USER MESSAGE -->
                    <div class="message-row user">
                        <div>
                            <div class="bubble"><?= nl2br(htmlspecialchars($chat['message'])); ?></div>
                            <div class="time">You • <?= $chat['created_at']; ?></div>
                        </div>
                    </div>

                    <!-- STAFF REPLIES -->
                    <?php if (!empty($chat['reply'])): 
                        $replies = explode("\n", $chat['reply']);
                        foreach ($replies as $r):
                            $r = trim($r);
                            if ($r === '') continue;
                            if (strpos($r,'User:') === 0):
                                $msg = str_replace('User:','',$r);
                    ?>
                                <div class="message-row user">
                                    <div>
                                        <div class="bubble"><?= htmlspecialchars($msg); ?></div>
                                        <div class="time">You</div>
                                    </div>
                                </div>
                    <?php else: ?>
                                <div class="message-row staff">
                                    <div>
                                        <div class="bubble"><?= htmlspecialchars($r); ?></div>
                                        <div class="time">Staff</div>
                                    </div>
                                </div>
                    <?php
                            endif;
                        endforeach;
                    else: ?>
                        <div class="message-row staff">
                            <div class="bubble">No reply yet</div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- REPLY AREA FIXED -->
        <form method="POST" class="reply-fixed">
            <input type="hidden" name="message_id" value="<?= end($chats)['id'] ?? 0; ?>">
            <textarea name="user_reply" rows="1" placeholder="Type a message..."></textarea>
            <button type="submit" name="reply_submit" class="send-btn">➤</button>
        </form>

        

    </div>
</div>

<script>
// Scroll chat to bottom
const chatBox = document.querySelector('.chat-box');
if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
</script>

<?php include('includes/footer.php'); ?>