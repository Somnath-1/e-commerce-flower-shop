<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'includes/db.php';

if (!isset($_GET['order_id'])) {
    die("Invalid request.");
}

$order_id = intval($_GET['order_id']);
$user_id  = $_SESSION['user_id'];

// Fetch order info
$order_sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$order_stmt = $conn->prepare($order_sql);
$order_stmt->bind_param("ii", $order_id, $user_id);
$order_stmt->execute();
$order = $order_stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found.");
}

// Fetch order items with product image
$item_sql = "
    SELECT oi.*, p.image 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
";
$item_stmt = $conn->prepare($item_sql);
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$items = $item_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="max-w-5xl mx-auto p-6">
    
    <!-- Order Summary -->
    <div class="bg-white shadow-lg rounded-lg p-6 mb-6">
      <h1 class="text-2xl font-bold text-gray-800 mb-4">Order #<?php echo $order['id']; ?></h1>
      <p><span class="font-semibold">Date:</span> <?php echo htmlspecialchars($order['created_at']); ?></p>
      <p><span class="font-semibold">Payment Method:</span> <?php echo htmlspecialchars($order['payment_method']); ?></p>
      <p><span class="font-semibold">Status:</span> 
        <span class="px-3 py-1 text-sm rounded-lg
          <?php echo $order['status'] === 'Pending' ? 'bg-yellow-100 text-yellow-700' : 
                    ($order['status'] === 'Completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'); ?>">
          <?php echo htmlspecialchars($order['status']); ?>
        </span>
      </p>
    </div>

    <!-- Order Items -->
    <div class="bg-white shadow-lg rounded-lg p-6">
      <h2 class="text-xl font-bold text-gray-800 mb-4">Ordered Items</h2>
      <div class="space-y-4">
        <?php while ($item = $items->fetch_assoc()): ?>
          <div class="flex items-center bg-gray-50 p-4 rounded-lg shadow-sm hover:shadow-md transition">
            
            <!-- Product Image -->
            <?php if (!empty($item['image'])): ?>
              <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                   alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                   class="w-20 h-20 object-cover rounded-lg border">
            <?php else: ?>
              <div class="w-20 h-20 flex items-center justify-center bg-gray-200 text-gray-500 rounded-lg">
                No Image
              </div>
            <?php endif; ?>

            <!-- Product Info -->
            <div class="ml-4 flex-1">
              <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($item['product_name']); ?></h3>
              <p class="text-sm text-gray-600">Quantity: <?php echo $item['quantity']; ?></p>
              <p class="text-sm text-gray-600">Price: ₹<?php echo number_format($item['price'], 2); ?></p>
              <p class="font-bold text-gray-800 mt-1">Total: ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- Back to Orders -->
    <div class="mt-6">
      <a href="my_orders.php" class="px-5 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
        ← Back to My Orders
      </a>
    </div>

  </div>
</body>
</html>
