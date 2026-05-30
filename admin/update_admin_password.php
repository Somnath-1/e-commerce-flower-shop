<?php
include("../includes/db.php");

// Create a new hashed password
$newHash = password_hash('admin123', PASSWORD_DEFAULT);

// Update admin password
if ($conn->query("UPDATE admins SET password='$newHash' WHERE username='admin'") === TRUE) {
    echo "Password updated!";
} else {
    echo "Error updating password: " . $conn->error;
}

$conn->close();
?>
