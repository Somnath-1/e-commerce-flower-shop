<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$order = mysqli_query($conn, "SELECT * FROM orders WHERE id=$id");
$o = mysqli_fetch_assoc($order);

if (!$o) {
    echo "<p>Order not found!</p>";
    exit;
}

// Updated query to also get the product image
$items = mysqli_query($conn, "
    SELECT oi.quantity, oi.price, p.name, p.image 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $id
");
?>

<?php include 'admin_header.php'; ?>

<div class="container mt-4">
    <h2 class="mb-3">Order #<?php echo htmlspecialchars($o['id']); ?> Details</h2>
    <a href="orders.php" class="btn btn-secondary mb-3">⬅ Back to Orders</a>

    <div class="card p-3 mb-3 shadow-sm">
        <p><strong>User ID:</strong> <?php echo htmlspecialchars($o['user_id']); ?></p>
        <p><strong>Total:</strong> ₹<?php echo number_format($o['total_amount'], 2); ?></p>
        <p><strong>Status:</strong> <?php echo ucfirst(htmlspecialchars($o['status'])); ?></p>
        <p><strong>Date:</strong> <?php echo htmlspecialchars($o['created_at']); ?></p>
    </div>

    <div class="card p-3 mb-3 shadow-sm">
        <h5>Shipping Address</h5>
        <p>
            <?php echo htmlspecialchars($o['address']); ?><br>
            <?php echo htmlspecialchars($o['city']); ?>, <?php echo htmlspecialchars($o['state']); ?> - <?php echo htmlspecialchars($o['zip']); ?><br>
            <?php echo htmlspecialchars($o['country']); ?>
        </p>
    </div>

    <h5>Items</h5>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($item = mysqli_fetch_assoc($items)): ?>
                <tr>
                    <td>
                        <img src="../uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 75px; height: 75px; object-fit: cover;">
                    </td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                    <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'admin_footer.php'; ?>