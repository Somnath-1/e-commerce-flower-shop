<?php
session_start();
include '../includes/db.php';

// 1. Check if the user is an authenticated admin
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

// 2. Validate the product ID from the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect back to the manage products page if no ID is provided
    header("Location: manage_products.php");
    exit;
}

$product_id = intval($_GET['id']);

// 3. Prepare the SQL statement to prevent SQL injection
$sql = "DELETE FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    // Handle error if prepare fails
    die("Error preparing statement: " . $conn->error);
}

// 4. Bind the ID and execute the statement
$stmt->bind_param("i", $product_id);
$stmt->execute();

// 5. Check if the product was actually deleted
if ($stmt->affected_rows > 0) {
    // Optional: add a success message to a session variable
    $_SESSION['message'] = "Product deleted successfully!";
} else {
    // Optional: add a message if the product was not found or deleted
    $_SESSION['message'] = "Product could not be deleted or not found.";
}

// 6. Close the statement and redirect back to the product list
$stmt->close();
$conn->close();

header("Location: manage_products.php");
exit;
?>