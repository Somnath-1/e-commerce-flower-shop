<?php
session_start();

// Include DB connection
if (!file_exists('includes/db.php')) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection file not found.']);
    exit;
}
include 'includes/db.php';

header('Content-Type: application/json');

// Get raw POST data
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Validate request
if (json_last_error() !== JSON_ERROR_NONE || empty($data['product_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request data. Product ID not provided.']);
    exit;
}

$product_id = intval($data['product_id']);

if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

// ✅ Fetch id, name, price, image
$sql = "SELECT id, name, price, image FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare SQL statement.']);
    exit;
}

$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // ✅ Use product_id as key (cleaner)
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += 1;
    } else {
        $product['quantity'] = 1;
        $_SESSION['cart'][$product_id] = $product;
    }

    // Count items in cart
    $cart_count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }

    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart!',
        'count' => $cart_count
    ]);
} else {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
}

$conn->close();
?>
