<?php
include('../includes/db.php');

$q = $_GET['q'] ?? '';

$sql = "SELECT * FROM places 
        WHERE name LIKE ? OR description LIKE ?";

$stmt = $conn->prepare($sql);

$search = "%$q%";
$stmt->bind_param("ss", $search, $search);

$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()):
?>

<div class="card">
    <img src="<?php echo $row['image']; ?>" 
         style="width:100%;height:170px;border-radius:10px;object-fit:cover;">

    <h3><?php echo $row['name']; ?></h3>
    <p><?php echo substr($row['description'],0,90); ?>...</p>
    <p style="color:#38bdf8;font-weight:600;">$<?php echo $row['price']; ?></p>

    <div class="btn-group">
        <a class="btn-outline" href="place-details.php?id=<?php echo $row['id']; ?>">View</a>
    </div>
</div>

<?php endwhile; ?>