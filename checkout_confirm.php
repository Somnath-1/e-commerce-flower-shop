<?php
session_start();
include 'includes/db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Must have selected address
if (!isset($_SESSION['selected_address'])) {
    header("Location: checkout_address.php");
    exit;
}

// Must have payment method selected
if (!isset($_SESSION['payment_method'])) {
    header("Location: checkout_payment.php");
    exit;
}

// Must have items in cart
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    die("<h3>Your cart is empty.</h3><a href='index.php'>Go Home</a>");
}

$user_id = $_SESSION['user_id'];
$address_id = $_SESSION['selected_address'];
$payment_method = $_SESSION['payment_method'];

/* -----------------------
   Fetch Address
------------------------*/
$addrQuery = $conn->query("
    SELECT * FROM addresses 
    WHERE id='$address_id' AND user_id='$user_id'
");

if ($addrQuery->num_rows == 0) {
    die("Invalid address selected.");
}

$address = $addrQuery->fetch_assoc();

/* -----------------------
   Fetch Cart Items
------------------------*/
$cartItems = [];
$subtotal = 0;

foreach ($_SESSION['cart'] as $product_id => $item) {

    $quantity = $item['quantity'];

    $productQ = $conn->query("
        SELECT id, name, price, image 
        FROM products 
        WHERE id='$product_id'
    ");

    if ($productQ->num_rows > 0) {
        $prod = $productQ->fetch_assoc();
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
    <title>Confirm Order</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f8f8f8; }
        .box { background: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
        .product { display: flex; align-items: center; margin-bottom: 10px; }
        .product img { width: 80px; height: 80px; border-radius: 5px; margin-right: 15px; }
        .btn { background: #ff6600; color: white; padding: 12px 25px; border: none; border-radius: 6px; font-size: 18px; cursor: pointer; }
        .btn:hover { background: #e65c00; }
    </style>
</head>
<body>

<h2>Confirm Your Order</h2>

<!-- ADDRESS -->
<div class="box">
    <h3>Delivery Address</h3>
    <b><?= $address['full_name'] ?> (<?= $address['mobile_no'] ?>)</b><br>
    <?= $address['address_line'] ?><br>
    <?= $address['city'] ?>, <?= $address['state'] ?> - <?= $address['zip'] ?><br>
</div>

<!-- PAYMENT -->
<div class="box">
    <h3>Payment Method</h3>
    <strong><?= strtoupper($payment_method) ?></strong>
</div>

<!-- ITEMS -->
<div class="box">
    <h3>Your Items</h3>

    <?php foreach ($cartItems as $item) { ?>
        <div class="product">
            <img src="uploads/<?= $item['image']; ?>" alt="">
            <div>
                <strong><?= $item['name']; ?></strong><br>
                Price: ₹<?= $item['price']; ?><br>
                Qty: <?= $item['quantity']; ?><br>
                Total: <b>₹<?= $item['total']; ?></b>
            </div>
        </div>
    <?php } ?>

</div>

<!-- PRICE -->
<div class="box">
    <h3>Price Summary</h3>
    Subtotal: ₹<?= number_format($subtotal, 2); ?><br>
    Delivery Charge: ₹<?= number_format($delivery_charge, 2); ?><br>
    <hr>
    <b>Total Amount: ₹<?= number_format($total_amount, 2); ?></b>
</div>


<!-- PLACE ORDER -->
<form method="POST" action="place_order.php">
    <button class="btn">Place Order</button>
</form>

</body>
</html>
