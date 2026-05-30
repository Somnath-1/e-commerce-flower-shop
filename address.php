<?php
session_start();
include 'includes/db.php';

// ✅ Require login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=address.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- Handle Set Default ---
if (isset($_GET['set_default'])) {
    $address_id = intval($_GET['set_default']);

    // First remove default from all
    $conn->query("UPDATE addresses SET is_default = 0 WHERE user_id = $user_id");

    // Set new default
    $stmt = $conn->prepare("UPDATE addresses SET is_default = 1 WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $address_id, $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: address.php?msg=Default+address+updated");
    exit;
}

// --- Handle Delete ---
if (isset($_GET['delete'])) {
    $address_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM addresses WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $address_id, $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: address.php?msg=Address+deleted");
    exit;
}

// ✅ Fetch user addresses
$stmt = $conn->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$address_result = $stmt->get_result();
$addresses = $address_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Addresses</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: "Poppins", sans-serif; background:#f8f9fa; padding:30px; }
        .container { max-width:900px; margin:auto; background:white; padding:30px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.1); }
        h1 { color:#d11242; text-align:center; margin-bottom:30px; }
        .address-card { border:1px solid #ddd; padding:20px; border-radius:12px; margin-bottom:20px; position:relative; }
        .default-badge { background:#d11242; color:white; padding:4px 8px; border-radius:6px; font-size:12px; position:absolute; top:10px; right:10px; }
        .actions { margin-top:15px; }
        .actions a { text-decoration:none; margin-right:10px; padding:8px 12px; border-radius:8px; font-size:14px; }
        .edit { background:#007bff; color:white; }
        .delete { background:#dc3545; color:white; }
        .set-default { background:#28a745; color:white; }
        .add-btn { display:inline-block; margin-bottom:20px; padding:12px 20px; background:#ff4081; color:white; border-radius:8px; text-decoration:none; font-weight:bold; }
    </style>
</head>
<body>
<div class="container">
    <h1>My Addresses</h1>
    <a href="add_address.php" class="add-btn">➕ Add New Address</a>

    <?php if (count($addresses) > 0): ?>
        <?php foreach ($addresses as $row): ?>
            <div class="address-card">
                <p><strong><?= htmlspecialchars($row['full_name']); ?></strong></p>
                <p><?= htmlspecialchars($row['mobile_no']); ?></p>
                <p><?= htmlspecialchars($row['address_line']); ?>, <?= htmlspecialchars($row['city']); ?>, <?= htmlspecialchars($row['state']); ?> - <?= htmlspecialchars($row['zip']); ?></p>
                
                <?php if ($row['is_default']): ?>
                    <span class="default-badge">Default</span>
                <?php endif; ?>

                <div class="actions">
                    <a href="edit_address.php?id=<?= $row['id']; ?>" class="edit"><i class="fa fa-edit"></i> Edit</a>
                    <a href="address.php?delete=<?= $row['id']; ?>" class="delete" onclick="return confirm('Delete this address?')"><i class="fa fa-trash"></i> Delete</a>
                    <?php if (!$row['is_default']): ?>
                        <a href="address.php?set_default=<?= $row['id']; ?>" class="set-default"><i class="fa fa-check"></i> Set Default</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="color:red;">⚠️ No address found. Please <a href="add_address.php">add an address</a>.</p>
    <?php endif; ?>
</div>
</body>
</html>
