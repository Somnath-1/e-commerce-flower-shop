<?php
session_start();
include 'includes/db.php';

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
$user_id = 1; // You should replace this with the actual logged-in user ID, from a session for example

// Start a transaction to ensure both operations succeed or fail together
$conn->begin_transaction();

try {
    // Check if the product exists in the wishlist
    $check_sql = "SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    if ($check_stmt === false) {
        throw new Exception('Database check preparation failed: ' . $conn->error);
    }
    $check_stmt->bind_param("ii", $user_id, $product_id);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows == 0) {
        throw new Exception('Product not found in wishlist.');
    }
    $check_stmt->close();

    // Delete the product from the wishlist
    $delete_sql = "DELETE FROM wishlist WHERE user_id = ? AND product_id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    if ($delete_stmt === false) {
        throw new Exception('Database deletion preparation failed: ' . $conn->error);
    }
    $delete_stmt->bind_param("ii", $user_id, $product_id);

    if (!$delete_stmt->execute()) {
        throw new Exception('Failed to remove product from wishlist: ' . $delete_stmt->error);
    }
    $delete_stmt->close();
    
    // Commit the transaction
    $conn->commit();

    echo json_encode(['success' => true, 'message' => 'Product removed from wishlist.']);

} catch (Exception $e) {
    // Rollback the transaction on error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    $conn->close();
}
?>
