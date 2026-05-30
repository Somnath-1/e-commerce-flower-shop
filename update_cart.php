<?php
session_start();
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$response = ['success' => false, 'message' => ''];

if (!isset($input['product_id']) || !isset($input['quantity'])) {
    $response['message'] = 'Missing product_id or quantity.';
} else {
    $product_id = intval($input['product_id']);
    $quantity = intval($input['quantity']);

    if ($quantity <= 0) {
        $response['message'] = 'Quantity must be a positive number.';
    } elseif (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        $response['success'] = true;
        $response['message'] = 'Cart updated successfully.';
    } else {
        $response['message'] = 'Product not found in cart.';
    }
}

echo json_encode($response);
?>
