<?php
session_start();
include 'includes/db.php';

// ✅ Require login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=add_address.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- Handle form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name    = trim($_POST['full_name']);
    $mobile_no        = trim($_POST['mobile_no']);
    $address_line = trim($_POST['address_line']);
    $city         = trim($_POST['city']);
    $state        = trim($_POST['state']);
    $zip      = trim($_POST['zip']);
    $is_default   = isset($_POST['is_default']) ? 1 : 0;

    if (empty($full_name) || empty($mobile_no) || empty($address_line) || empty($city) || empty($state) || empty($zip)) {
        $error = "⚠️ All fields are required.";
    } else {
        // ✅ If user selects default, unset other defaults
        if ($is_default) {
            $conn->query("UPDATE addresses SET is_default = 0 WHERE user_id = $user_id");
        }

        $stmt = $conn->prepare("INSERT INTO addresses (user_id, full_name, mobile_no, address_line, city, state, zip, is_default) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssssi", $user_id, $full_name, $mobile_no, $address_line, $city, $state, $zip, $is_default);

        if ($stmt->execute()) {
            header("Location: address.php?success=1");
            exit;
        } else {
            $error = "❌ Error adding address: " . $conn->error;
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Address</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f8f9fa;
            padding: 30px;
        }
        .form-container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #d11242;
        }
        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            background: #d11242;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #b50f37;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add New Address</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="text" name="mobile_no" placeholder="Mobile Number" required>
            <textarea name="address_line" placeholder="Street Address" required></textarea>
            <input type="text" name="city" placeholder="City" required>
            <input type="text" name="state" placeholder="State" required>
            <input type="text" name="zip" placeholder="Zipcode" required>
            <label>
                <input type="checkbox" name="is_default"> Set as Default Address
            </label>
            <button type="submit">Save Address</button>
        </form>
    </div>
</body>
</html>
