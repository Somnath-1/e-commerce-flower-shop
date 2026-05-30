<?php
// Start the session at the very beginning to ensure it's available.
session_start();

// Include the database connection file.
include 'includes/db.php';

// --- Function to sanitize input to prevent SQL Injection ---
function sanitize_input($data) {
    global $conn;
    return mysqli_real_escape_string($conn, $data);
}

// --- Handle Add to Cart Logic ---
if (isset($_GET['action']) && $_GET['action'] === 'add_to_cart' && isset($_GET['product_id'])) {
    $product_id = intval(sanitize_input($_GET['product_id']));

    // Check if the product exists in the database
    $sql = "SELECT id, name, price, image FROM products WHERE id = $product_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // Initialize the cart if it doesn't exist
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $found_in_cart = false;
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] === $product_id) {
                $_SESSION['cart'][$key]['quantity'] += 1;
                $found_in_cart = true;
                break;
            }
        }
        
        if (!$found_in_cart) {
            $product['quantity'] = 1;
            $_SESSION['cart'][] = $product;
        }
    }
    // Redirect to prevent re-submitting the form on refresh
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// --- Handle Delete from Cart Logic (For removing an item) ---
if (isset($_GET['action']) && $_GET['action'] === 'delete_from_cart' && isset($_GET['product_id'])) {
    $product_id = intval(sanitize_input($_GET['product_id']));
    
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] === $product_id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// --- Fetch product details for items in the cart (using the existing logic) ---
$cart_items_data = [];
$total_price = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = [];
    foreach ($_SESSION['cart'] as $item) {
        $product_ids[] = intval($item['id']);
    }

    if (!empty($product_ids)) {
        $ids_string = implode(',', $product_ids);
        
        // Use prepared statements to prevent SQL injection (better than array_map)
        $sql = "SELECT id, name, price, image FROM products WHERE id IN ($ids_string)";
        $result = $conn->query($sql);
    
        if ($result->num_rows > 0) {
            $product_details = [];
            while ($product = $result->fetch_assoc()) {
                $product_details[$product['id']] = $product;
            }
            
            foreach ($_SESSION['cart'] as $item) {
                if (isset($product_details[$item['id']])) {
                    $product = $product_details[$item['id']];
                    $quantity = $item['quantity'];
                    $subtotal = $product['price'] * $quantity;
                    $total_price += $subtotal;
                    
                    $cart_items_data[] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'image' => $product['image'],
                        'quantity' => $quantity,
                        'subtotal' => $subtotal
                    ];
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Shopping Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url(
        "https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        );
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: #343a40;
            line-height: 1.6;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .title-font {
            font-family: "Playfair Display", serif;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            position: relative;
        }
        
        h1 {
            color: #d11242;
            text-align: center;
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
        }
        
        .header-icons {
            position: absolute;
            top: 30px;
            right: 30px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            color: #888;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            gap: 5px;
        }
        
        .back-link:hover {
            color: #d11242;
        }
        
        .empty-cart-message {
            text-align: center;
            font-size: 1.2rem;
            color: #777;
            padding: 50px 0;
            background: #fff0f5;
            border: 2px dashed #ffc0cb;
            border-radius: 15px;
            margin: 30px auto;
        }
        
        .empty-cart-message p {
            font-size: 1.5rem;
            margin-top: 10px;
            color: #d11242;
        }
        
        .cart-items-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .cart-item-card {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }

        .cart-item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.1);
        }

        .cart-item-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex: 1;
        }
        
        .cart-item-info img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #eee;
        }
        
        .item-details {
            flex-grow: 1;
        }

        .item-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: #495057;
        }

        .item-price {
            font-size: 1.1rem;
            color: #6c757d;
            margin-top: 5px;
        }

        .item-subtotal {
            font-size: 1.2rem;
            font-weight: 600;
            color: #d11242;
            text-align: right;
            min-width: 100px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .quantity-control button {
            background: #f1f3f5;
            border: 1px solid #dee2e6;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            transition: background 0.2s, border-color 0.2s;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .quantity-control button:hover {
            background: #e9ecef;
            border-color: #d11242;
        }

        .quantity-control input {
            width: 50px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 8px;
            -moz-appearance: textfield;
        }
        
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .button-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .btn-buy-now {
            background: linear-gradient(135deg, #d11242, #ff69b4);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            font-weight: 500;
            box-shadow: 0 5px 15px rgba(209, 18, 66, 0.2);
            white-space: nowrap;
        }

        .btn-buy-now:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(209, 18, 66, 0.3);
        }

        .btn-delete {
            background: none;
            border: none;
            cursor: pointer;
            color: #d11242;
            font-size: 1.5rem;
            opacity: 0.7;
            transition: opacity 0.2s, transform 0.2s;
        }

        .btn-delete:hover {
            opacity: 1;
            transform: scale(1.1);
        }

        .cart-summary {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.5rem;
            font-weight: 600;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .grand-total {
            color: #d11242;
        }
        
        .place-order-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s, box-shadow 0.2s;
            font-weight: 600;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.2);
            white-space: nowrap;
        }
        
        .place-order-btn:hover {
            background: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
        }
        
        #status-message {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 12px 25px;
            background-color: #333;
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.25);
            z-index: 1000;
            display: none;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .cart-item-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .item-details {
                margin-top: 15px;
            }
            
            .item-name {
                text-align: left;
            }
            
            .button-group {
                width: 100%;
                justify-content: space-between;
                margin-top: 15px;
            }
            
            .cart-summary {
                flex-direction: column;
                align-items: flex-end;
                gap: 15px;
            }

            .place-order-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-icons">
            <a href="product.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Shop</a>
        </div>
        <h1 class="title-font">My Shopping Cart</h1>
        
        <?php if (empty($cart_items_data)): ?>
            <div class="empty-cart-message">
                Your cart is currently empty.
                <p class="title-font" style="color: #d11242;">Why not add some flowers?</p>
            </div>
        <?php else: ?>
            <div class="cart-items-list">
                <?php foreach ($cart_items_data as $item): ?>
                <div class="cart-item-card" data-product-id="<?php echo htmlspecialchars($item['id']); ?>">
                    <div class="cart-item-info">
                        <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="item-details">
                            <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="item-price">₹<?php echo htmlspecialchars(number_format($item['price'], 2)); ?></div>
                        </div>
                    </div>
                    
                    <div class="quantity-control">
                        <button class="minus-btn">-</button>
                        <input type="number" class="quantity-input" value="<?php echo htmlspecialchars($item['quantity']); ?>" min="1">
                        <button class="plus-btn">+</button>
                    </div>

                    <div class="item-subtotal">₹<span class="subtotal"><?php echo htmlspecialchars(number_format($item['subtotal'], 2)); ?></span></div>
                    
                    <div class="button-group">
                        <button class="btn-buy-now" title="Buy this Now">Buy Now</button>
                        <a href="?action=delete_from_cart&product_id=<?php echo htmlspecialchars($item['id']); ?>" class="btn-delete" title="Remove Item"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <div>Total:</div>
                <div class="grand-total">₹<span id="grand-total"><?php echo htmlspecialchars(number_format($total_price, 2)); ?></span></div>
            </div>
            
            <div style="text-align: right; margin-top: 20px;">
                <button class="place-order-btn">Place Order</button>
            </div>
        <?php endif; ?>
    </div>
    <div id="status-message"></div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const statusMessage = document.getElementById('status-message');

            function showStatus(message, success = true) {
                statusMessage.textContent = message;
                statusMessage.style.backgroundColor = success ? '#4CAF50' : '#F44336';
                statusMessage.style.display = 'block';
                setTimeout(() => {
                    statusMessage.style.display = 'none';
                }, 3000);
            }

            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', (event) => {
                    const row = event.target.closest('.cart-item-card');
                    const productId = row.dataset.productId;
                    
                    fetch('delete_from_cart.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ product_id: productId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showStatus(data.message, true);
                            row.remove();
                            updateGrandTotal();
                        } else {
                            showStatus('Error: ' + data.message, false);
                        }
                    })
                    .catch(error => {
                        console.error('Fetch error:', error);
                        showStatus('An error occurred. Please try again.', false);
                    });
                });
            });

            document.querySelectorAll('.plus-btn').forEach(button => {
                button.addEventListener('click', (event) => {
                    const input = event.target.closest('.quantity-control').querySelector('.quantity-input');
                    input.value = parseInt(input.value) + 1;
                    updateQuantity(input);
                });
            });

            document.querySelectorAll('.minus-btn').forEach(button => {
                button.addEventListener('click', (event) => {
                    const input = event.target.closest('.quantity-control').querySelector('.quantity-input');
                    if (input.value > 1) {
                        input.value = parseInt(input.value) - 1;
                        updateQuantity(input);
                    }
                });
            });

            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', (event) => {
                    updateQuantity(event.target);
                });
            });

            function updateQuantity(inputElement) {
                const row = inputElement.closest('.cart-item-card');
                const productId = row.dataset.productId;
                const newQuantity = parseInt(inputElement.value);

                if (newQuantity < 1) {
                    showStatus('Quantity cannot be less than 1.', false);
                    inputElement.value = 1;
                    return;
                }

                fetch('update_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ product_id: productId, quantity: newQuantity })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const price = parseFloat(row.querySelector('.item-price').textContent.replace('₹', ''));
                        const subtotal = price * newQuantity;
                        row.querySelector('.subtotal').textContent = subtotal.toFixed(2);
                        updateGrandTotal();
                    } else {
                        showStatus('Error: ' + data.message, false);
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    showStatus('An error occurred. Please try again.', false);
                });
            }

            document.querySelectorAll('.btn-buy-now').forEach(button => {
    button.addEventListener('click', (event) => {
        const row = event.target.closest('.cart-item-card');
        const productId = row.dataset.productId;
        const quantity = row.querySelector('.quantity-input').value;
        
        fetch('buy_now.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${productId}&quantity=${quantity}`
        })
        .then(() => {
            window.location.href = 'checkout.php?mode=buy_now';
        })
        .catch(error => {
            console.error('Fetch error:', error);
            alert('An error occurred. Please try again.');
        });
    });
});


            document.querySelector('.place-order-btn').addEventListener('click', () => {
                // Redirect to the checkout page instead of fetching process_order.php
                window.location.href = 'checkout.php';
            });

            function updateGrandTotal() {
                let newGrandTotal = 0;
                document.querySelectorAll('.subtotal').forEach(subtotalSpan => {
                    newGrandTotal += parseFloat(subtotalSpan.textContent);
                });
                document.getElementById('grand-total').textContent = newGrandTotal.toFixed(2);
            }
        });
    </script>
</body>
</html>
