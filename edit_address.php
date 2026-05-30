<?php
session_start();
include 'includes/db.php';

// ✅ Require login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=address.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$address_id = intval($_GET['id'] ?? 0);

if ($address_id <= 0) {
    header("Location: address.php?msg=Invalid+address");
    exit;
}

// ✅ Fetch existing address
$stmt = $conn->prepare("SELECT * FROM addresses WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $address_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$address = $result->fetch_assoc();
$stmt->close();

if (!$address) {
    header("Location: address.php?msg=Address+not+found");
    exit;
}

// ✅ Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name   = trim($_POST['full_name']);
    $mobile_no       = trim($_POST['mobile_no']);
    $address_line= trim($_POST['address_line']);
    $city        = trim($_POST['city']);
    $state       = trim($_POST['state']);
    $zip     = trim($_POST['zip']);

    if ($full_name && $mobile_no && $address_type && $city && $state && $zip) {
        $stmt = $conn->prepare("UPDATE addresses 
            SET full_name = ?, mobile_no = ?, address_line = ?, city = ?, state = ?, zip = ?
            WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ssssssii", $full_name, $mobile_no, $address_line, $city, $state, $zip, $address_id, $user_id);

        if ($stmt->execute()) {
            header("Location: address.php?msg=Address+updated+successfully");
            exit;
        } else {
            $error = "❌ Error updating address: " . $conn->error;
        }
        $stmt->close();
    } else {
        $error = "⚠️ All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Address</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: "Poppins", sans-serif; background:#f8f9fa; padding:30px; }
        .container { max-width:700px; margin:auto; background:white; padding:30px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.1); }
        h1 { text-align:center; color:#d11242; margin-bottom:25px; }
        form input { width:100%; padding:12px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc; font-size:1rem; }
        .btn { display:block; width:100%; padding:14px; background:#d11242; color:white; border:none; border-radius:8px; font-size:1.1rem; cursor:pointer; transition:0.3s; }
        .btn:hover { background:#b00e38; }
        .back { display:inline-block; margin-top:15px; color:#555; text-decoration:none; font-size:14px; }
        .error { color:red; margin-bottom:15px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Address</h1>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" value="<?= htmlspecialchars($address['full_name']); ?>" required>
        <input type="text" name="mobile_no" placeholder="Mobile Number" value="<?= htmlspecialchars($address['mobile_no']); ?>" required>
        <input type="text" name="address_type" placeholder="Street Address" value="<?= htmlspecialchars($address['address_line']); ?>" required>
        <input type="text" name="city" placeholder="City" value="<?= htmlspecialchars($address['city']); ?>" required>
        <input type="text" name="state" placeholder="State" value="<?= htmlspecialchars($address['state']); ?>" required>
        <input type="text" name="zip" placeholder="Zipcode" value="<?= htmlspecialchars($address['zip']); ?>" required>

        <button type="submit" class="btn">Update Address</button>
    </form>

    <a href="address.php" class="back">← Back to My Addresses</a>
</div>
</body>
</html>
