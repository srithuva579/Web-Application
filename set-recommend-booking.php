<?php
session_start();

/* validate */
if (!isset($_POST['plan_id']) || !isset($_POST['persons'])) {
    die("Invalid request");
}

/* store session (your payment-gateway needs this) */
$_SESSION['plan_id'] = $_POST['plan_id'];
$_SESSION['persons'] = $_POST['persons'];

/* redirect to your EXISTING payment gateway */
header("Location: payment-gateway.php");
exit();