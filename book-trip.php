<?php
session_start();

// check login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // validate inputs
    if (!isset($_POST['plan_id']) || !isset($_POST['persons'])) {
        die("Invalid request!");
    }

    $plan_id = intval($_POST['plan_id']);
    $persons = intval($_POST['persons']);

    // basic validation
    if ($plan_id <= 0 || $persons <= 0) {
        die("Invalid data!");
    }

    // store in session (TEMP for payment page)
    $_SESSION['plan_id'] = $plan_id;
    $_SESSION['persons'] = $persons;

    // redirect to payment page
    header("Location: payment-gateway.php");
    exit();
} else {
    // block direct access
    header("Location: user-dashboard.php");
    exit();
}
?>