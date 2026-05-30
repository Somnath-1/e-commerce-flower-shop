<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    
    // Check if the user exists before trying to delete
    $check_user = mysqli_query($conn, "SELECT id FROM users WHERE id = $user_id");
    if (mysqli_num_rows($check_user) > 0) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $user_id");
    }
}

// Redirect back to the manage users page
header("Location: manage_users.php");
exit;
?>