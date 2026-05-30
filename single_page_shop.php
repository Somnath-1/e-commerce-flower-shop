<?php
// Start the session at the very beginning to ensure it's available.
session_start();

// --- Product Data (Dummy for demonstration) ---
$products = [
    1 => ['name' => 'Red Roses Bouquet', 'price' => 25.00],
    2 => ['name' => 'Sunflower Bunch', 'price' => 18.50],
    3 => ['name' => 'Mixed Flowers Basket', 'price' => 30.00],
];

// --- Handle Add to Cart Logic ---
// We'll use a GET parameter 'action' to control the page's behavior.
if (isset($_GET['action']) && $_GET['action'] === 'add_to_cart' && isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);

    // Check if the product exists in our dummy data
    if (isset($products[$product_id])) {
        $product = $products[$product_id];

        // Initialize the cart if it doesn't exist
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if the product is already in the cart
        $found_in_cart = false;
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] === $product_id) {
                // If found, increment quantity
                $_SESSION['cart'][$key]['quantity'] += 1;
                $found_in_cart = true;
                break;
            }
        }

        // If not found, add it as a new item
        if (!$found_in_cart) {
            $product['id'] = $product_id;
            $product['quantity'] = 1;
            $_SESSION['cart'][] = $product;
        }

        // Redirect to prevent re-submitting the form on refresh
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// --- Handle Clear Cart Logic ---
if (isset($_GET['action']) && $_GET['action'] === 'clear_cart') {
    unset($_SESSION['cart']);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// --- View Cart Logic (Count items) ---
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blooms & Bouquets Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }
        .cart-link {
            font-size: 1.2em;
            text-decoration: none;
            color: #d14170;
            font-weight: bold;
        }
        .product-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            padding: 20px 0;
        }
        .product-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            width: calc(33.333% - 20px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        .product-card h3 {
            margin: 10px 0;
        }
        .product-card .price {
            font-size: 1.2em;
            color: #d14170;
            font-weight: bold;
        }
        .product-card .add-btn {
            background-color: #d14170;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            text-decoration: none;
            display: inline-block;
        }
        .cart-view {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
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
        <header>
            <h1>Blooms & Bouquets Shop</h1>
            <a href="?view=cart" class="cart-link">
                My Cart (<?php echo $cart_count; ?> items)
            </a>
        </header>

        <?php if (isset($_GET['view']) && $_GET['view'] === 'cart'): ?>
            <div class="cart-view">
                <h2>Your Shopping Cart</h2>
                <?php if ($cart_count > 0): ?>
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
                            $grand_total = 0;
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
                    <a href="?action=clear_cart" class="add-btn">Clear Cart</a>
                <?php else: ?>
                    <p class="empty-cart-message">Your cart is empty.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $id => $product): ?>
                    <div class="product-card">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                        <a href="?action=add_to_cart&product_id=<?php echo $id; ?>" class="add-btn">Add to Cart</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
