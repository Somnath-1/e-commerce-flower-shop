<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['selected_address'])) {
    header("Location: checkout_address.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$address_id = $_SESSION['selected_address'];

/* --------------------------
   FETCH SELECTED ADDRESS 
---------------------------*/
$addrQuery = $conn->query("SELECT * FROM addresses WHERE id='$address_id' AND user_id='$user_id'");
$address = $addrQuery->fetch_assoc();

/* --------------------------
   FETCH CART ITEMS
---------------------------*/
$cartItems = [];
$subtotal = 0;

foreach ($_SESSION['cart'] as $pid => $item) {

    $quantity = is_array($item) ? $item['quantity'] : $item;

    $p = $conn->query("SELECT id, name, price, image FROM products WHERE id=$pid");
    if ($p->num_rows > 0) {
        $prod = $p->fetch_assoc();
        $prod['quantity'] = $quantity;
        $prod['total'] = $prod['price'] * $quantity;
        $subtotal += $prod['total'];
        $cartItems[] = $prod;
    }
}

$delivery_charge = 40;
$total_amount = $subtotal + $delivery_charge;
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Summary</title>
<style>
body { font-family: Arial; margin: 20px; }
.box { border: 1px solid #ccc; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
.product { display: flex; align-items: center; margin-bottom: 10px; }
.product img { width: 80px; height: 80px; border-radius: 5px; margin-right: 15px; }
.summary { font-size: 18px; }
.btn { background: green; color: white; padding: 10px 20px; border: 0; font-size: 18px; cursor: pointer; }
</style>
</head>
<body>

<h2>Order Summary</h2>

<!-- DELIVERY ADDRESS -->
<div class="box">
    <h3>Delivery Address</h3>
    <strong><?= $address['address_type']; ?></strong><br>
    <?= $address['full_name']; ?> (<?= $address['mobile_no']; ?>)<br>
    <?= $address['address_line']; ?><br>
    <?= $address['city']; ?>, <?= $address['state']; ?> - <?= $address['zip']; ?><br>
</div>

<!-- CART ITEMS -->
<div class="box">
    <h3>Your Items</h3>

    <?php foreach ($cartItems as $item) { ?>
        <div class="product">
            <img src="uploads/<?= $item['image']; ?>" alt="">
            <div>
                <strong><?= $item['name']; ?></strong><br>
                Price: ₹<?= $item['price']; ?><br>
                Qty: <?= $item['quantity']; ?><br>
                Subtotal: <strong>₹<?= $item['total']; ?></strong>
            </div>
        </div>
    <?php } ?>

</div>

<!-- PRICE SUMMARY -->
<div class="box summary">
    <h3>Price Details</h3>
    Subtotal: ₹<?= number_format($subtotal, 2); ?><br>
    Delivery Charge: ₹<?= number_format($delivery_charge, 2); ?><br>
    <hr>
    <strong>Total Amount: ₹<?= number_format($total_amount, 2); ?></strong>
</div>

<form method="POST" action="checkout_payment.php">
    <button class="btn">Proceed to Payment</button>
</form>

</body>
</html>
