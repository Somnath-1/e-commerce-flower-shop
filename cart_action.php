<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';

if (isset($_GET['action'])) {
    $action = $_GET['action'];

    if ($action == 'add' && isset($_GET['id'])) {
        $product_id = intval($_GET['id']);
        $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
        if ($row = mysqli_fetch_assoc($result)) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity']++;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'name' => $row['name'],
                    'price' => $row['price'],
                    'image' => $row['image'],
                    'quantity' => 1
                ];
            }
        }
    }

    if ($action == 'remove' && isset($_GET['id'])) {
        unset($_SESSION['cart'][$_GET['id']]);
    }

    if ($action == 'update' && isset($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $id => $qty) {
            $_SESSION['cart'][$id]['quantity'] = max(1, intval($qty));
        }
    }
}

header("Location: $redirect");
exit;
?>
