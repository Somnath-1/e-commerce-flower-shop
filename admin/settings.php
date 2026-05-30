<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Add your admin panel CSS here for consistency */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            margin: 0;
        }
        .main-content {
            margin-left: 250px; /* Adjust based on your sidebar width */
            padding: 20px;
        }
        .settings-container {
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        h2 {
            color: #ff69b4;
        }
    </style>
</head>
<body>
    <?php include 'admin_header.php'; ?>

    <div class="main-content">
        <div class="settings-container">
            <h2><i class="fas fa-cogs"></i> Admin Settings</h2>
            <p>This is where you can manage your site's settings, such as:</p>
            <ul>
                <li>Change Admin Password</li>
                <li>Update Site Logo</li>
                <li>Configure Payment Gateways</li>
            </ul>
            <p>This page is a placeholder. You can add more functionality here.</p>
        </div>
    </div>

    <?php include 'admin_footer.php'; ?>
</body>
</html>