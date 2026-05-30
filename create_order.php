<?php
require 'vendor/autoload.php';

use Razorpay\Api\Api;

session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(["success" => false, "message" => "Login required"]));
}

$api_key = "rzp_test_RhcwCdsFHRkH5C";
$api_secret = "ZG6Ze3VHrRNufhYx3uVBBA2D";

$api = new Api($api_key, $api_secret);

$amount = $_POST['amount'] ?? 0;

if ($amount <= 0) {
    die(json_encode(["success" => false, "message" => "Invalid amount"]));
}

$order = $api->order->create([
    "receipt" => "order_rcpt_".time(),
    "amount" => $amount * 100,  // Razorpay accepts paise
    "currency" => "INR"
]);

echo json_encode([
    "success" => true,
    "order_id" => $order['id']
]);
?>
