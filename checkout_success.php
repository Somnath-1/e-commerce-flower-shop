<?php
session_start();
require 'includes/db.php';

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'] ?? 0;

// Fetch order
$order_sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($order_sql);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "Order not found!";
    exit;
}

// Fetch items with product details
$item_sql = "SELECT oi.*, p.name, p.price, p.image 
             FROM order_items oi 
             JOIN products p ON oi.product_id = p.id 
             WHERE oi.order_id = ?";
$stmt_items = $conn->prepare($item_sql);
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Success</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="max-w-5xl mx-auto p-6">
    
    <!-- Success Banner -->
    <div class="bg-white shadow-md rounded-xl p-8 text-center mb-6">
      <h1 class="text-3xl font-bold text-green-600 flex justify-center items-center gap-2">
        🎉 Thank You!
      </h1>
      <p class="mt-2 text-gray-700">Your order 
        <span class="font-semibold text-pink-600">#<?php echo $order['id']; ?></span> 
        has been placed successfully.
      </p>
    </div>

    <!-- Order Summary -->
    <div class="bg-white shadow-md rounded-xl p-6 mb-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Order Summary</h2>
      <p class="text-gray-700"><strong>Total Amount:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></p>
      <p class="text-gray-700"><strong>Payment Method:</strong> 
        <?php echo !empty($order['payment_method']) ? htmlspecialchars($order['payment_method']) : 'Not specified'; ?>
      </p>
      <p class="text-gray-700"><strong>Delivery Address:</strong> 
        <?php echo !empty($order['address_line']) ? htmlspecialchars($order['address_line']) : 'Not specified'; ?>
      </p>
    </div>

    <!-- Order Items -->
    <div class="bg-white shadow-md rounded-xl p-6 mb-6">
      <h2 class="text-xl font-semibold text-pink-600 flex items-center gap-2">
        🛒 Order Items
      </h2>
      <div class="mt-4 space-y-4">
        <?php while ($item = $items->fetch_assoc()): ?>
          <div class="flex items-center bg-gray-50 p-4 rounded-lg shadow-sm">
            <!-- Product Image -->
            <?php if (!empty($item['image'])): ?>
              <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                   alt="<?php echo htmlspecialchars($item['name']); ?>" 
                   class="w-20 h-20 object-cover rounded-lg border">
            <?php else: ?>
              <div class="w-20 h-20 flex items-center justify-center bg-gray-200 text-gray-500 rounded-lg">
                No Image
              </div>
            <?php endif; ?>

            <!-- Item Details -->
            <div class="ml-5 flex-1">
              <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($item['name']); ?></h3>
              <p class="text-gray-600">₹<?php echo number_format($item['price'], 2); ?> × <?php echo $item['quantity']; ?></p>
              <p class="text-pink-600 font-semibold">Subtotal: ₹<?php echo number_format($item['subtotal'], 2); ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-center gap-4">
      <a href="index.php" 
         class="px-6 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
        🛍️ Continue Shopping
      </a>
      <a href="my_orders.php" 
         class="px-6 py-3 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition">
        📦 View My Orders
      </a>
    </div>

  </div>
</body>
</html>
