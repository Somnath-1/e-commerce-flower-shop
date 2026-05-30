<?php
session_start();

// Redirect if cart is empty
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    die("<h2>Your cart is empty</h2>");
}

// Calculate total amount
$total_amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// Save total in session (used later in payment page)
$_SESSION['checkout_total'] = $total_amount;

// Save address if submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['name']) || empty($_POST['mobile']) || empty($_POST['address']) || empty($_POST['pincode'])) {
        $error = "All fields are required.";
    } else {
        $_SESSION['checkout_address'] = [
            "name" => $_POST['name'],
            "mobile" => $_POST['mobile'],
            "address" => $_POST['address'],
            "pincode" => $_POST['pincode']
        ];

        header("Location: checkout_summary.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Delivery Address</title>
</head>
<body>

<h2>Delivery Address</h2>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Mobile:</label><br>
    <input type="text" name="mobile" required><br><br>

    <label>Address:</label><br>
    <textarea name="address" required></textarea><br><br>

    <label>Pincode:</label><br>
    <input type="text" name="pincode" required><br><br>

    <button type="submit">Continue</button>
</form>

<hr>

<h3>Your Cart</h3>

<?php foreach ($_SESSION['cart'] as $item): ?>
    <p>
        <?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)
        — ₹<?php echo $item['price'] * $item['quantity']; ?>
    </p>
<?php endforeach; ?>

<h3>Total: ₹<?php echo number_format($total_amount, 2); ?></h3>

</body>
</html>
