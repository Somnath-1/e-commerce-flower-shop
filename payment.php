<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['pending_order'])) {
    echo "<h2>No pending order found.</h2>";
    exit;
}

$order = $_SESSION['pending_order'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['make_payment'])) {
    $user_id = 1; // Replace with $_SESSION['user_id']
    $product_id = $order['product_id'];
    $quantity = $order['quantity'];
    $address = $order['address'];
    $payment_method = $order['payment_method'];
    $total = $order['total'];

    $sql = "SELECT price FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->bind_result($price);
    $stmt->fetch();
    $stmt->close();

    // Insert into orders
    $order_sql = "INSERT INTO orders (user_id, total_amount, status, payment_method, payment_status, shipping_status, shipping_address, created_at) 
                  VALUES (?, ?, 'pending', ?, 'paid', 'pending', ?, NOW())";
    $stmt = $conn->prepare($order_sql);
    $stmt->bind_param("idss", $user_id, $total, $payment_method, $address);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert order item
    $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmt_item = $conn->prepare($item_sql);
    $stmt_item->bind_param("iiid", $order_id, $product_id, $quantity, $price);
    $stmt_item->execute();

    unset($_SESSION['pending_order']); // clear session
    echo "<script>alert('Payment Successful! Order placed.'); window.location='orders.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; text-align: center; padding: 50px; }
        .card { background: white; padding: 20px; border-radius: 10px; display: inline-block; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        input { padding: 10px; margin: 10px 0; width: 90%; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #27ae60; color: white; padding: 10px 20px; border: none; margin-top: 15px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1e8449; }
    </style>
</head>
<body>

<div class="card">
    <h2>Payment Page</h2>
    <p><strong>Amount:</strong> ₹<?php echo $order['total']; ?></p>
    <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>

    <?php if ($order['payment_method'] == "UPI"): ?>
        <input type="text" placeholder="Enter UPI ID" required>
    <?php elseif ($order['payment_method'] == "Card"): ?>
        <input type="text" placeholder="Card Number" required><br>
        <input type="text" placeholder="Expiry Date (MM/YY)" required><br>
        <input type="text" placeholder="CVV" required>
    <?php endif; ?>

    <form method="post">
        <button type="submit" name="make_payment">Make Payment</button>
    </form>
</div>

</body>
</html>
