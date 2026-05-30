<?php
session_start();
include 'includes/db.php';

// Ensure Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ensure POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request.");
}

// Collect POST data
$address_id = intval($_POST['address_id'] ?? 0);
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method'] ?? '');

if ($address_id <= 0 || empty($payment_method)) {
    die("All fields are required. <a href='checkout_payment.php'>Go Back</a>");
}

/* -----------------------------------
   FETCH ADDRESS DETAILS
----------------------------------- */
$stmt = $conn->prepare("
    SELECT full_name, mobile_no, address_line, city, state, zip
    FROM addresses 
    WHERE id = ? AND user_id = ?
");
$stmt->bind_param("ii", $address_id, $user_id);
$stmt->execute();
$address = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$address) {
    die("Invalid address. <a href='checkout_payment.php'>Go Back</a>");
}

/* -----------------------------------
   PREPARE ORDER ITEMS
----------------------------------- */
$order_items = [];
$grand_total = 0;

// Buy Now
if (isset($_SESSION['buy_now'])) {
    $item = $_SESSION['buy_now'];

    $order_items[] = [
        "id"       => $item['id'],
        "name"     => $item['name'],
        "price"    => $item['price'],
        "quantity" => $item['quantity'],
        "subtotal" => $item['subtotal']
    ];

    $grand_total = $item['subtotal'];
}

// Cart Items
elseif (!empty($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $cartItem) {

        $subtotal = $cartItem['price'] * $cartItem['quantity'];

        $order_items[] = [
            "id"       => $cartItem['id'],
            "name"     => $cartItem['name'],
            "price"    => $cartItem['price'],
            "quantity" => $cartItem['quantity'],
            "subtotal" => $subtotal
        ];

        $grand_total += $subtotal;
    }
}

if (empty($order_items)) {
    die("Cart is empty. <a href='shop.php'>Shop Now</a>");
}

/* -----------------------------------
   INSERT ORDER
----------------------------------- */

// Create full address text
$full_address = $address['address_line'] . ", " .
                $address['city'] . ", " .
                $address['state'] . " - " .
                $address['zip'];

// Insert order
$stmt = $conn->prepare("
    INSERT INTO orders (
        user_id, customer_name, phone, address, total_amount, payment_method, status
    ) VALUES (?, ?, ?, ?, ?, ?, 'Pending')
");

$stmt->bind_param(
    "isssds",
    $user_id,
    $address['full_name'],
    $address['mobile_no'],
    $full_address,
    $grand_total,
    $payment_method
);

if ($stmt->execute()) {

    $order_id = $stmt->insert_id;
    $stmt->close();

    /* -----------------------------------
       INSERT ORDER ITEMS
    ----------------------------------- */

    $item_stmt = $conn->prepare("
        INSERT INTO order_items (
            order_id, product_id, product_name, price, quantity, subtotal
        ) VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($order_items as $item) {
        $item_stmt->bind_param(
            "iisddi",
            $order_id,
            $item['id'],
            $item['name'],
            $item['price'],
            $item['quantity'],
            $item['subtotal']
        );
        $item_stmt->execute();
    }

    $item_stmt->close();

    // Clear Cart & Buy Now
    unset($_SESSION['cart']);
    unset($_SESSION['buy_now']);

    // Redirect to success
    header("Location: checkout_success.php?order_id=" . $order_id);
    exit;

} else {
    echo "Error placing order: " . $conn->error;
}

$conn->close();
?>
