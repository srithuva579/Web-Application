<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "
SELECT 
    b.*,

    COALESCE(t.plan_name, r.name) AS plan_name,
    COALESCE(p.name, r.name) AS place_name,
    COALESCE(p.image, r.image) AS image,
    COALESCE(t.price, r.price) AS price

FROM bookings b

LEFT JOIN trip_plans t ON b.plan_id = t.id
LEFT JOIN places p ON t.place_id = p.id
LEFT JOIN recommended_places r ON b.plan_id = r.id

WHERE b.user_id = ?
ORDER BY b.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include('includes/header.php'); ?>

<h2 class="title">📦 My Bookings</h2>

<div class="container">

<?php if ($result->num_rows > 0): ?>
<?php while ($row = $result->fetch_assoc()): ?>

<?php
$status = $row['status'] ?? 'Pending';
$images = explode(',', $row['image'] ?? '');
?>

<div class="card" id="card-<?php echo $row['id']; ?>">

    <div class="top">
        <h3 class="place">🌍 <?php echo $row['place_name']; ?></h3>

        <span class="badge <?php echo strtolower($status); ?>">
            <?php echo $status; ?>
        </span>
    </div>

    <img src="<?php echo $row['image'] ?? 'default.jpg'; ?>" class="img">

    <div class="info">
        <p><b>Plan:</b> <?php echo $row['plan_name'] ?? 'Unknown Plan'; ?>
        <p><b>Persons:</b> <?php echo $row['persons']; ?></p>
        <p><b>Total:</b> $<?php echo $row['total_price']; ?></p>
        <p><b>Date:</b> <?php echo $row['booking_date']; ?></p>
    </div>

    <div class="bottom" id="bottom-<?php echo $row['id']; ?>">

        <?php if ($status == 'Pending'): ?>
            <button class="cancel-btn" data-id="<?php echo $row['id']; ?>">
                Cancel Booking
            </button>
        <?php else: ?>
            <span class="note">No actions available</span>
        <?php endif; ?>

    </div>

</div>

<?php endwhile; ?>
<?php else: ?>

<div class="empty-box">
    <h3>😢 No bookings found</h3>
    <p>Start booking your dream destinations!</p>
</div>

<?php endif; ?>

</div>

<!-- STYLE -->
<style>
body {
    margin: 0;
    font-family: Poppins, sans-serif;
    background: linear-gradient(-45deg,#0f172a,#1e293b,#020617);
    color: white;
}

/* TITLE */
.title {
    text-align: center;
    margin: 25px;
    font-size: 26px;
}

/* GRID LAYOUT (PROFESSIONAL CARD SYSTEM) */
.container {
    max-width: 1100px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    padding: 20px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.06);
    border-radius: 16px;
    padding: 15px;
    border: 1px solid rgba(255,255,255,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* TOP */
.top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.place {
    font-size: 18px;
    color: #e2e8f0;
}

/* IMAGE */
.img {
    width: 100%;
    height: 190px;
    object-fit: cover;
    border-radius: 12px;
    margin: 10px 0;
}

/* INFO (FIXED TEXT VISIBILITY) */
.info p {
    color: #cbd5e1;
    margin: 5px 0;
}

/* ===== STATUS BADGES (PRO STYLE) ===== */
.badge {
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.pending {
    background: #facc15;
    color: #000;
}

.approved {
    background: #22c55e;
    color: #fff;
}

.rejected {
    background: #ef4444;
    color: #fff;
}

.cancelled {
    background: #64748b;
    color: #fff;
}

/* BUTTON */
.cancel-btn {
    width: 100%;
    background: linear-gradient(135deg,#ef4444,#b91c1c);
    border: none;
    padding: 10px;
    color: white;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

.cancel-btn:hover {
    transform: scale(1.03);
    box-shadow: 0 0 10px rgba(255,0,0,0.4);
}

/* NOTE */
.note {
    font-size: 13px;
    color: #94a3b8;
}

/* EMPTY STATE */
.empty-box {
    grid-column: 1/-1;
    text-align: center;
    padding: 50px;
    color: #cbd5e1;
}

/* FOOTER FIX (if included footer overlaps) */
footer {
    margin-top: auto;
}
</style>

<!-- SCRIPT -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).on('click', '.cancel-btn', function () {

    let id = $(this).data('id');
    let bottom = $("#bottom-" + id);
    let btn = $(this);

    if (!confirm("Cancel this booking?")) return;

    btn.text("Cancelling...");

    $.post('cancel-booking.php', { booking_id: id }, function (res) {

        if (res.trim() === "success") {

            bottom.html('<span class="badge cancelled">Cancelled</span>');

        } else {
            btn.text("Cancel Booking");
            alert("Failed to cancel");
        }

    });

});
</script>

<?php include('includes/footer.php'); ?>