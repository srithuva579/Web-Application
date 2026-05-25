<?php
include('includes/db.php');

$q = $_GET['q'] ?? '';

$result = $conn->query("
    SELECT * FROM places 
    WHERE name LIKE '%$q%' 
    OR description LIKE '%$q%'
");
?>

<h2>Search Results</h2>

<div class="grid">
<?php while($row = $result->fetch_assoc()): ?>
    <div class="card">
        <h3><?= $row['name'] ?></h3>
    </div>
<?php endwhile; ?>
</div>