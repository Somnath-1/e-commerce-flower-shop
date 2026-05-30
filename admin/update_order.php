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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");
    header("Location: orders.php");
    exit;
}
?>

<?php include 'admin_header.php'; ?>

<div class="container mt-4">
    <h2 class="mb-3">Update Order #<?php echo $o['id']; ?></h2>
    <a href="orders.php" class="btn btn-secondary mb-3">⬅ Back to Orders</a>

    <form method="post" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="pending" <?php if ($o['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                <option value="processing" <?php if ($o['status'] == 'processing') echo 'selected'; ?>>Processing</option>
                <option value="shipped" <?php if ($o['status'] == 'shipped') echo 'selected'; ?>>Shipped</option>
                <option value="delivered" <?php if ($o['status'] == 'delivered') echo 'selected'; ?>>Delivered</option>
                <option value="cancelled" <?php if ($o['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

<?php include 'admin_footer.php'; ?>
