<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'includes/db.php';
$user_id = $_SESSION['user_id'];

// Fetch orders with the first product image
$sql = "
    SELECT o.*, 
           (SELECT p.image 
            FROM order_items oi 
            JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = o.id 
            LIMIT 1) as first_image
    FROM orders o 
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="max-w-6xl mx-auto p-6">

    <h1 class="text-3xl font-bold text-gray-800 mb-6">My Orders</h1>

    <?php if ($orders->num_rows > 0): ?>
      <div class="space-y-5">
        <?php while ($order = $orders->fetch_assoc()): ?>
          <div class="bg-white shadow-md rounded-lg p-5 flex items-center hover:shadow-lg transition">

            <!-- Product Thumbnail -->
            <?php if (!empty($order['first_image'])): ?>
              <img src="uploads/<?php echo htmlspecialchars($order['first_image']); ?>" 
                   alt="Order Image" 
                   class="w-20 h-20 object-cover rounded-lg border">
            <?php else: ?>
              <div class="w-20 h-20 flex items-center justify-center bg-gray-200 text-gray-500 rounded-lg">
                No Image
              </div>
            <?php endif; ?>

            <!-- Order Info -->
            <div class="ml-5 flex-1">
              <h2 class="text-lg font-semibold text-gray-800">Order #<?php echo $order['id']; ?></h2>
              <p class="text-sm text-gray-600">Date: <?php echo htmlspecialchars($order['created_at']); ?></p>
              <p class="text-sm text-gray-600">Payment: <?php echo htmlspecialchars($order['payment_method']); ?></p>
              <p class="text-sm text-gray-600">Total: ₹<?php echo number_format($order['total_amount'], 2); ?></p>
              <span class="inline-block mt-2 px-3 py-1 text-sm rounded-lg
                <?php echo $order['status'] === 'Pending' ? 'bg-yellow-100 text-yellow-700' : 
                            ($order['status'] === 'Completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'); ?>">
                <?php echo htmlspecialchars($order['status']); ?>
              </span>
            </div>

            <!-- View Button -->
            <div>
              <a href="order_details.php?order_id=<?php echo $order['id']; ?>" 
                 class="px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                View Details →
              </a>
            </div>

          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="bg-white shadow-md rounded-lg p-6 text-center">
        <p class="text-gray-600">You haven’t placed any orders yet.</p>
      </div>
    <?php endif; ?>

    <!-- Back to Shop -->
    <div class="mt-6">
      <a href="index.php" class="px-5 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition">
        ← Back to Shop
      </a>
    </div>

  </div>
</body>
</html>
