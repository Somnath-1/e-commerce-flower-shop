<?php
session_start();
header('Content-Type: application/json');
include 'includes/db.php';

$cart_count = 0;
$wishlist_count = 0;
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0; // Use the user ID from the session

// Get Cart Count from session
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

// Get Wishlist Count from database (only if user is logged in)
if ($user_id > 0) {
    $sql_wishlist = "SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?";
    $stmt_wishlist = $conn->prepare($sql_wishlist);
    $stmt_wishlist->bind_param("i", $user_id);
    $stmt_wishlist->execute();
    $result_wishlist = $stmt_wishlist->get_result()->fetch_assoc();
    $wishlist_count = $result_wishlist['total'] ? $result_wishlist['total'] : 0;
    $stmt_wishlist->close();
}

echo json_encode([
    'success' => true,
    'cart_count' => $cart_count,
    'wishlist_count' => $wishlist_count
]);

$conn->close();
?>
