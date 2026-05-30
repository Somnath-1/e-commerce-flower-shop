<?php
// Start the session to access the cart data.
session_start();

// Include the database connection file. While not strictly necessary for this page,
// it's good practice for a complete e-commerce application.
if (file_exists('includes/db.php')) {
    include 'includes/db.php';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .cart-table th, .cart-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .cart-table th {
            background-color: #f2f2f2;
            color: #555;
        }
        .cart-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-section {
            text-align: right;
            margin-top: 20px;
            font-size: 1.2em;
            font-weight: bold;
        }
        .empty-cart-message {
            text-align: center;
            color: #777;
            padding: 50px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Your Shopping Cart</h1>

        <?php
        // Check if the cart session variable exists and is not empty.
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            $grand_total = 0;
            ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Loop through each item in the cart.
                    foreach ($_SESSION['cart'] as $item) {
                        $subtotal = $item['price'] * $item['quantity'];
                        $grand_total += $subtotal;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td>$<?php echo number_format($subtotal, 2); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>

            <div class="total-section">
                Total: $<?php echo number_format($grand_total, 2); ?>
            </div>

            <?php
        } else {
            // Display a message if the cart is empty.
            ?>
            <p class="empty-cart-message">Your cart is empty.</p>
            <?php
        }
        ?>
    </div>
</body>
</html>
