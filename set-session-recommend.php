<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$place_id = intval($_POST['place_id']);
$persons = intval($_POST['persons']);

/* GET PLACE */
$stmt = $conn->prepare("SELECT * FROM recommended_places WHERE id=?");
$stmt->bind_param("i", $place_id);
$stmt->execute();
$place = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$place){
    die("Invalid place");
}

/* IMPORTANT → convert to plan format for payment gateway */
$_SESSION['plan_id'] = $place_id;   // reuse ID as plan_id
$_SESSION['persons'] = $persons;

/* redirect to your existing payment gateway */
header("Location: payment-gateway.php");
exit();
?>