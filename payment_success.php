<?php
session_start();

if (!isset($_GET['payment_id'])) {
    die("Payment failed or cancelled.");
}

$payment_id = $_GET['payment_id'];

$_SESSION['payment_confirmed'] = true;
$_SESSION['payment_id'] = $payment_id;

// Redirect to place order
header("Location: place_order.php");
exit;

?>
