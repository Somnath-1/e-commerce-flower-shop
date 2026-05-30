<?php
session_start();
include 'includes/db.php'; // Ensure this path is correct

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method. Must be POST.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['product_id']) || empty($input['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Product ID is missing.']);
    exit;
}

$product_id = intval($input['product_id']);
$user_id = 1; // Replace with the actual logged-in user ID, from a session for example

// Check if the product is already in the wishlist
$check_sql = "SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?";
$check_stmt = $conn->prepare($check_sql);
if ($check_stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Database check preparation failed: ' . $conn->error]);
    exit;
}
$check_stmt->bind_param("ii", $user_id, $product_id);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Product is already in your wishlist.']);
    $check_stmt->close();
    $conn->close();
    exit;
}

$check_stmt->close();

// Add the product to the wishlist table
$sql = "INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Database insert preparation failed: ' . $conn->error]);
    exit;
}
$stmt->bind_param("ii", $user_id, $product_id);

if ($stmt->execute()) {
    // Get the updated wishlist count
    $count_sql = "SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?";
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param("i", $user_id);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result()->fetch_assoc();
    $wishlist_count = $count_result['total'];

    echo json_encode(['success' => true, 'message' => 'Product added to wishlist!', 'count' => $wishlist_count]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add product to wishlist: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
