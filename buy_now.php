<?php
session_start();
include "includes/db.php"; // database connection

if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);

    // Fetch product details
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<h2 style='text-align:center;color:red;'>Product not found!</h2>";
        exit;
    }
    $stmt->close();
} else {
    echo "<h2 style='text-align:center;color:red;'>No product selected!</h2>";
    exit;
}

// Store Buy Now product in session
$_SESSION['buy_now'] = [
    'id'       => $row['id'],
    'name'     => $row['name'],
    'price'    => $row['price'],
    'image'    => $row['image'],
    'quantity' => 1,
    'subtotal' => $row['price']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buy Now</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f8f9fa;
            text-align: center;
            padding: 50px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            max-width: 500px;
            text-align: left;
        }
        img {
            max-width: 100%;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        h2 {
            color: #d11242;
            margin-bottom: 10px;
        }
        p {
            font-size: 1rem;
            margin: 8px 0;
        }
        form {
            margin-top: 20px;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
        }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
        }
        .confirm {
            background: linear-gradient(135deg, #d11242, #ff69b4);
            color: white;
            width: 100%;
        }
        .confirm:hover {
            background: linear-gradient(135deg, #c0103b, #ff4da6);
        }
        .back {
            background: #eee;
            color: #333;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
            text-align: center;
        }
        .back:hover {
            background: #ddd;
        }
    </style>
</head>
<body>

<div class="card">
    <h2><?php echo htmlspecialchars($row['name']); ?></h2>
    <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
    <p><strong>Price:</strong> ₹<?php echo number_format($row['price'], 2); ?></p>
    <p><strong>Description:</strong> <?php echo htmlspecialchars($row['description']); ?></p>

    <!-- Checkout Form for Buy Now -->
    <form method="POST" action="place_order.php">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="address" rows="3" placeholder="Shipping Address" required></textarea>

        <!-- Payment Method Dropdown -->
        <select name="payment_method" required>
            <option value="">Select Payment Method</option>
            <option value="COD">Cash on Delivery</option>
            <option value="UPI">UPI</option>
            <option value="Card">Credit/Debit Card</option>
        </select>

        <!-- Mode to tell place_order.php -->
        <input type="hidden" name="mode" value="buy_now">

        <button type="submit" class="btn confirm">Confirm Order</button>
    </form>

    <a href="product.php" class="btn back">← Back to Shop</a>
</div>

</body>
</html>
