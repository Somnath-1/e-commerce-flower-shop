<?php
// PHP logic to start session and include database connection
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// include database connection once
require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MySite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');
        * {
            font-family: 'Poppins', sans-serif;
        }
        .title-font {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body>
    <header class="bg-white shadow-lg py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="index.php" class="flex items-center space-x-2">
                <i class="fas fa-seedling text-3xl text-pink-500"></i>
                <h1 class="title-font text-2xl font-bold text-gray-800">MySite</h1>
            </a>

            <nav class="hidden md:flex items-center space-x-6">
                <a href="index.php" class="text-gray-600 hover:text-pink-500 transition duration-300 font-semibold">Home</a>
                <a href="about.php" class="text-gray-600 hover:text-pink-500 transition duration-300 font-semibold">About</a>
                <a href="contact.php" class="text-gray-600 hover:text-pink-500 transition duration-300 font-semibold">Contact</a>
            </nav>

            <div class="flex items-center space-x-4">
                <?php if (!empty($_SESSION['user_name'])): ?>
                    <span class="text-gray-600 font-medium hidden md:block">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="profile.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-full transition duration-200">
                        <i class="fas fa-user mr-2"></i>Profile
                    </a>
                    <a href="logout.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-full transition duration-200">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-full transition duration-200">
                        Login
                    </a>
                    <a href="register.php" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-full transition duration-200">
                        Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>