<?php
session_start();
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$response = ['success' => false, 'message' => ''];

if (!isset($input['product_id'])) {
    $response['message'] = 'Missing product_id.';
} else {
    $product_id = intval($input['product_id']);

    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        $response['success'] = true;
        $response['message'] = 'Product removed from cart successfully.';
    } else {
        $response['message'] = 'Product not found in cart.';
    }
}

echo json_encode($response);
?>
