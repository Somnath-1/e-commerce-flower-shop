<?php
session_start();
include 'includes/db.php';

// ✅ Require login before checkout
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch user addresses
$address_query = "SELECT * FROM addresses WHERE user_id = '$user_id'";
$address_result = $conn->query($address_query);

// ✅ Fetch available payment methods
$payment_query = "SELECT * FROM payment_methods";
$payment_result = $conn->query($payment_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Blossom Haven</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafb;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 700px;
            margin: 50px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 30px 40px;
        }
        h1 {
            color: #e91e63;
            text-align: left;
            font-size: 30px;
            margin-bottom: 30px;
        }
        h3 {
            margin-top: 20px;
            color: #333;
        }
        .address-box {
            background: #f4f5f7;
            padding: 12px 15px;
            margin-bottom: 12px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        .address-box:hover {
            background: #fdeef4;
        }
        .address-box input {
            margin-right: 10px;
        }
        select, button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
        }
        button {
            background-color: #e91e63;
            color: white;
            font-size: 18px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
            cursor: pointer;
        }
        button:hover {
            background-color: #d81b60;
        }
        .no-address {
            background: #fff4f4;
            padding: 15px;
            border: 1px solid #ffbcbc;
            border-radius: 10px;
            color: #b71c1c;
            text-align: center;
        }
        a.add-address {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            background: #e91e63;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 500;
        }
        a.add-address:hover {
            background: #c2185b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-shopping-cart"></i> Checkout</h1>

        <form action="place_order.php" method="POST">
            <h3><i class="fas fa-map-marker-alt"></i> Select Delivery Address</h3>
            <?php
            if ($address_result->num_rows > 0) {
                while ($row = $address_result->fetch_assoc()) {
                    echo '<div class="address-box">
                            <input type="radio" name="address_id" value="' . $row['id'] . '" required>
                            <label>' . htmlspecialchars($row['address_type']) . ', ' . 
                            htmlspecialchars($row['address_line']) . ', ' .
                            htmlspecialchars($row['city']) . ', ' . 
                            htmlspecialchars($row['state']) . ' - ' . 
                            htmlspecialchars($row['zip']) . '</label>
                          </div>';
                }
            } else {
                echo '<div class="no-address">No saved addresses found.<br>
                      <a href="add_address.php" class="add-address">+ Add New Address</a></div>';
            }
            ?>

            <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
            <select name="payment_method" required>
                <option value="">-- Select Payment Method --</option>
                <?php
                if ($payment_result->num_rows > 0) {
                    while ($method = $payment_result->fetch_assoc()) {
                        echo '<option value="' . $method['method_name'] . '">' . $method['method_name'] . '</option>';
                    }
                }
                ?>
            </select>

            <button type="submit" name="place_order">Place Order</button>
        </form>
    </div>
</body>
</html>

<?php
$conn->close();
?>
