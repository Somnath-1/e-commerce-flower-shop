<?php
include("../includes/db.php");

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT); // secure hashing

// Check if admin already exists
$check = $conn->prepare("SELECT id FROM admins WHERE username=?");
$check->bind_param("s", $username);
$check->execute();
$check->store_result();

if ($check->num_rows == 0) {
    // Insert only if not exists
    $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);
    if ($stmt->execute()) {
        echo "Admin created successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    echo "Admin already exists!";
}

$check->close();
$conn->close();
?>
