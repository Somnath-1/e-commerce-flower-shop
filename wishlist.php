<?php
session_start();
include 'includes/db.php';

// Calculate total items in the cart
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
    <title>My Wishlist</title>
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
            background-color: #4ed5e4ff;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        .title-font {
            font-family: "Playfair Display", serif;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #692b8653;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: relative;
        }

        h1 {
            color: #d11242;
            text-align: center;
            font-size: 3.5rem;
            margin-bottom: 20px;
        }
        
        .header-icons {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .back-link {
            display: inline-block;
            color: #d11242;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .back-link:hover {
            color: #ff9a9e;
        }
        
        .header-icons a {
            text-decoration: none;
        }

        .header-icons button {
            background: none;
            border: none;
            color: #444;
            cursor: pointer;
            font-size: 1.5rem;
            transition: color 0.3s ease;
            position: relative;
            padding: 0.5rem;
            border-radius: 50%;
        }
        
        .header-icons button:hover {
            color: #d11242;
        }
        
        .header-icons button span {
            position: absolute;
            top: -0.5rem;
            right: -0.5rem;
            background: #d11242;
            color: white;
            font-size: 0.75rem;
            font-weight: bold;
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .empty-wishlist-message {
            text-align: center;
            font-size: 1.2rem;
            color: #777;
            padding: 50px 0;
            background: #fdf2f2;
            border: 1px dashed #d11242;
            border-radius: 15px;
            margin: 50px auto;
        }
        
        .empty-wishlist-message p {
            font-size: 1.5rem;
            margin-top: 10px;
        }

        .flower-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .flower-card {
            background-color: #eabcbcff;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(66, 44, 44, 0.58);
            transition: all 0.3s ease;
            cursor: pointer;
            overflow: hidden;
            position: relative;
        }
        
        .flower-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .flower-image {
            height: 250px;
            overflow: hidden;
        }
        
        .flower-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .flower-card:hover .flower-image img {
            transform: scale(1.08);
        }

        .flower-info {
            padding: 25px;
        }
        
        .flower-name {
            font-family: "Playfair Display", serif;
            color: #d11242;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }
        
        .flower-description {
            color: #666;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        
        .flower-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }
        
        .flower-price {
            color: #333;
            font-weight: bold;
            font-size: 1.4rem;
        }

        .flower-actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            background: linear-gradient(145deg, #d11242, #ff69b4);
            border: none;
            color: white;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 5px 15px rgba(209, 18, 66, 0.2);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .btn-action:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(209, 18, 66, 0.3);
        }
        
        .btn-action.delete-from-wishlist {
            background: linear-gradient(145deg, #ef5350, #ff8a80);
            box-shadow: 0 5px 15px rgba(239, 83, 80, 0.2);
        }
        
        .btn-action.delete-from-wishlist:hover {
            box-shadow: 0 8px 20px rgba(239, 83, 80, 0.3);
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
            transition: opacity 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-icons">
            <a href="product.php" class="back-link">Back to Shop</a>
            <a href="cart.php">
                <button title="Cart">
                    <i class="fas fa-shopping-cart"></i>
                    <span><?php echo $cart_count; ?></span>
                </button>
            </a>
        </div>
        <h1 class="title-font">My Wishlist</h1>
        <hr style="border: 0; height: 1px; background-color: #ddd; margin-bottom: 30px;">
        
        <div class="flower-cards">
            <?php
            $user_id = 1; // You need to replace this with the actual logged-in user ID
            
            $sql = "SELECT p.*, w.id AS wishlist_id FROM products p INNER JOIN wishlist w ON p.id = w.product_id WHERE w.user_id = ?";
            
            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                die("Prepare failed: " . htmlspecialchars($conn->error));
            }
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    echo '<div class="flower-card" data-wishlist-id="' . htmlspecialchars($product['wishlist_id']) . '" data-product-id="' . htmlspecialchars($product['id']) . '">';
                    echo '<a href="product_detail.php?id=' . htmlspecialchars($product['id']) . '">';
                    echo '<div class="flower-image">';
                    echo '<img src="uploads/' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '" />';
                    echo '</div>';
                    echo '</a>';
                    echo '<div class="flower-info">';
                    echo '<h4 class="flower-name title-font">' . htmlspecialchars($product['name']) . '</h4>';
                    echo '<p class="flower-description">' . htmlspecialchars($product['description']) . '</p>';
                    echo '<div class="flower-footer">';
                    echo '<span class="flower-price">₹' . htmlspecialchars(number_format($product['price'], 2)) . '</span>';
                    echo '<div class="flower-actions">';
                    echo '<button class="btn-action add-to-cart-btn" title="Add to Cart"><i class="fas fa-shopping-cart"></i></button>';
                    echo '<button class="btn-action delete-from-wishlist-btn" title="Remove from Wishlist"><i class="fas fa-trash"></i></button>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="empty-wishlist-message" style="width: 100%;">Your wishlist is currently empty.<p class="title-font" style="color: #d11242;">Why not add some flowers?</p></div>';
            }
            
            $stmt->close();
            $conn->close();
            ?>
        </div>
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

            const cartButtons = document.querySelectorAll('.add-to-cart-btn');
            const deleteButtons = document.querySelectorAll('.delete-from-wishlist-btn');

            cartButtons.forEach(button => {
                button.addEventListener('click', (event) => {
                    const card = event.target.closest('.flower-card');
                    const productId = card.getAttribute('data-product-id');

                    fetch('add_to_cart.php', {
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

            deleteButtons.forEach(button => {
                button.addEventListener('click', (event) => {
                    const card = event.target.closest('.flower-card');
                    const productId = card.getAttribute('data-product-id');
                    
                    fetch('delete_from_wishlist.php', {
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
                            card.remove(); // Remove the card from the page
                            
                            // You can also add code here to update the wishlist count on the page if needed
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
        });
    </script>
</body>
</html>
