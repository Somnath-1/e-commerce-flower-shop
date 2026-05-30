<?php
if (!isset($_SESSION)) {
    session_start();
}

$total_items = 0;
$total_price = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_items += $item['quantity'];
        $total_price += $item['price'] * $item['quantity'];
    }
}
?>

<!-- Mini Cart Dropdown -->
<div class="dropdown">
    <button class="btn btn-outline-primary dropdown-toggle" type="button" id="cartDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        🛒 Cart (<?php echo $total_items; ?>) - ₹<?php echo number_format($total_price, 2); ?>
    </button>
    <ul class="dropdown-menu dropdown-menu-end p-3" aria-labelledby="cartDropdown" style="min-width: 300px;">
        <?php if (!empty($_SESSION['cart'])): ?>
            <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                <li class="d-flex align-items-center mb-2">
                    <img src="<?php echo $item['image']; ?>" width="50" height="50" class="me-2 rounded">
                    <div class="flex-grow-1">
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                        ₹<?php echo number_format($item['price'], 2); ?> × <?php echo $item['quantity']; ?>
                    </div>
                    <a href="cart_action.php?action=remove&id=<?php echo $id; ?>" class="btn btn-sm btn-danger ms-2">✕</a>
                </li>
            <?php endforeach; ?>
            <hr>
            <li class="text-center">
                <a href="cart.php" class="btn btn-success btn-sm w-100">View Cart</a>
            </li>
        <?php else: ?>
            <li>Your cart is empty.</li>
        <?php endif; ?>
    </ul>
</div>
