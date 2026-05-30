<?php
session_start();
// Include the database connection file
require_once 'includes/db.php';

$cart_count = 0;
$wishlist_count = 0;
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0; // Use a default value if not set

if ($user_id > 0) {
    // Fetch cart count
    $sql_cart = "SELECT SUM(quantity) AS total FROM cart WHERE user_id = ?";
    $stmt_cart = $conn->prepare($sql_cart);
    $stmt_cart->bind_param("i", $user_id);
    $stmt_cart->execute();
    $result_cart = $stmt_cart->get_result()->fetch_assoc();
    $cart_count = $result_cart['total'] ? $result_cart['total'] : 0;
    $stmt_cart->close();

    // Fetch wishlist count
    $sql_wishlist = "SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?";
    $stmt_wishlist = $conn->prepare($sql_wishlist);
    $stmt_wishlist->bind_param("i", $user_id);
    $stmt_wishlist->execute();
    $result_wishlist = $stmt_wishlist->get_result()->fetch_assoc();
    $wishlist_count = $result_wishlist['total'] ? $result_wishlist['total'] : 0;
    $stmt_wishlist->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Blooms & Bouquets - Premium Flower Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
        .title-font { font-family: 'Playfair Display', serif; }
        .video-background {
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -2; object-fit: cover;
        }
        .overlay {
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: -1;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .logo-container {
            width: 60px; height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; border: 2px solid white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .logo-image { width: 80%; height: 80%; object-fit: contain; border-radius: 50%; }
        .logo-fallback { color: white; font-size: 24px; display: none; }
    </style>
</head>
<body class="min-h-screen text-gray-100">

    <!-- Video Background -->
    <video autoplay muted loop class="video-background">
        <source src="abc.mp4" type="video/mp4" />
    </video>
    <div class="overlay"></div>

    <!-- Header Navigation -->
    <header class="fixed top-0 w-full z-50 glass-effect">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="logo-container">
                        <img 
                            src="FLORIST.PNG.jpg" 
                            alt="Blooms & Bouquets Logo" 
                            class="logo-image"
                            onerror="this.style.display='none'; document.querySelector('.logo-fallback').style.display='flex';"
                        />
                        <div class="logo-fallback" style="display: none;">
                            <i class="fas fa-bouquet"></i>
                        </div>
                    </div>
                    <h1 class="title-font text-2xl font-bold text-pink-400 ml-3">Blooms & Bouquets</h1>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="text-white hover:text-pink-200 transition duration-200">Home</a>
                    <a href="product.php" class="text-white hover:text-pink-200 transition duration-200">Shop</a>
                    <a href="collection.php" class="text-white hover:text-pink-200 transition duration-200">Collections</a>
                    <a href="about.php" class="text-white hover:text-pink-200 transition duration-200">About</a>
                    <a href="contact.php" class="text-white hover:text-pink-200 transition duration-200">Contact</a>
                </nav>

                <!-- Right Side Icons -->
                <div class="flex items-center space-x-4">
                    <a href="cart.php" class="text-white hover:text-pink-200 transition duration-200 relative">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span id="cart-count" class="absolute top-0 right-0 transform translate-x-1/2 -translate-y-1/2 bg-pink-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center border-2 border-white">
                            <?php echo $cart_count; ?>
                        </span>
                    </a>
                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <!-- Logged-in user: Account dropdown -->
                        <div class="relative group">
                            <button class="flex items-center text-white hover:text-pink-200 transition duration-200 focus:outline-none">
                                <i class="fas fa-user-circle text-2xl mr-2"></i>
                                <span class="hidden md:block">Account</span>
                            </button>
                            <div class="absolute right-0 mt-2 py-2 w-48 bg-white rounded-lg shadow-xl opacity-0 scale-95 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 transform">
                                <a href="profile.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                    <i class="fas fa-user-edit mr-2"></i>My Profile
                                </a>
                                <a href="my_orders.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                    <i class="fas fa-box-open mr-2"></i>Orders
                                </a>
                                <a href="wishlist.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                    <i class="fas fa-heart mr-2"></i>Wishlist
                                    <!-- <span id="wishlist-count" class="ml-2 bg-pink-500 text-white text-xs font-bold rounded-full px-2 py-0.5">
                                        <?php echo $wishlist_count; ?>
                                    </span> -->
                                </a>
                                <a href="contact.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                    <i class="fas fa-envelope mr-2"></i>Contact
                                </a>
                                <a href="address.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                    <i class="fas fa-map-marker-alt mr-2"></i>Manage Address
                                </a>
                                <div class="border-t border-gray-200 my-2"></div>
                                <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-red-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Guest -->
                        <a href="login.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-full transition duration-200">
                            <i class="fas fa-user-circle mr-2"></i>Login
                        </a>
                    <?php endif; ?>
                    <button class="md:hidden text-white" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden glass-effect absolute top-full left-0 w-full hidden">
            <div class="container mx-auto px-6 py-4">
                <nav class="flex flex-col space-y-4">
                    <a href="index.php" class="text-black hover:text-pink-200 transition duration-200">Home</a>
                    <a href="product.php" class="text-black hover:text-pink-200 transition duration-200">Shop</a>
                    <a href="collection.php" class="text-black hover:text-pink-200 transition duration-200">Collections</a>
                    <a href="about.php" class="text-black hover:text-pink-200 transition duration-200">About</a>
                    <a href="contact.php" class="text-black hover:text-pink-200 transition duration-200">Contact</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center text-center">
        <div class="container mx-auto px-6">
            <h1 class="title-font text-4xl md:text-6xl font-bold text-pink-100 mb-6 drop-shadow-lg">
                Hi, We Are Blooms & Bouquets
            </h1>
            <p class="text-lg md:text-xl text-gray-200 mb-8">
                Welcome to our flower boutique 🌸 Bringing happiness through fresh blooms every day.
            </p>
            <a href="product.php" class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-full text-lg shadow-lg transition">
                Shop Now
            </a>
        </div>
    </section>

    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-60 hidden z-50 flex items-center justify-center p-4">
        <div id="modalContent"
             class="glass-effect rounded-xl shadow-2xl w-full max-w-md p-8 relative transform transition duration-300 ease-in-out opacity-0 scale-95"
             onclick="event.stopPropagation()">

            <button onclick="toggleLoginModal()"
                    class="absolute top-4 right-5 text-white hover:text-pink-300 text-3xl font-bold">&times;</button>

            <div class="flex justify-center mb-8 space-x-8 text-lg font-semibold">
                <div id="signInBtn" class="cursor-pointer text-pink-400" onclick="showSignIn()">Sign In</div>
                <div id="signUpBtn" class="cursor-pointer" onclick="showSignUp()">Sign Up</div>
            </div>

            <!-- Sign In Form -->
            <form id="signInForm" class="space-y-6" method="POST">
                <input type="email" placeholder="Email" class="w-full p-3 rounded-lg border" required />
                <input type="password" placeholder="Password" class="w-full p-3 rounded-lg border" required />
                <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white py-3 rounded-lg font-semibold">
                    Sign In
                </button>
            </form>

            <!-- Sign Up Form -->
            <form id="signUpForm" class="space-y-6 hidden" method="POST">
                <input type="text" placeholder="Name" class="w-full p-3 rounded-lg border" required />
                <input type="email" placeholder="Email" class="w-full p-3 rounded-lg border" required />
                <input type="tel" placeholder="Mobile No" pattern="[0-9]{10}" class="w-full p-3 rounded-lg border" required />
                <input type="password" placeholder="Password" class="w-full p-3 rounded-lg border" required />
                <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white py-3 rounded-lg font-semibold">
                    Sign Up
                </button>
            </form>
        </div>
    </div>

    <script>
        const loginModal = document.getElementById('loginModal');
        const modalContent = document.getElementById('modalContent');
        const signInForm = document.getElementById('signInForm');
        const signUpForm = document.getElementById('signUpForm');
        const signInBtn = document.getElementById('signInBtn');
        const signUpBtn = document.getElementById('signUpBtn');

        function toggleLoginModal() {
            if (loginModal.classList.contains('hidden')) {
                loginModal.classList.remove('hidden');
                requestAnimationFrame(() => {
                    modalContent.style.opacity = '1';
                    modalContent.style.transform = 'scale(1)';
                });
                showSignIn();
            } else {
                modalContent.style.opacity = '0';
                modalContent.style.transform = 'scale(0.95)';
                setTimeout(() => loginModal.classList.add('hidden'), 300);
            }
        }
        function showSignIn() {
            signInForm.classList.remove('hidden');
            signUpForm.classList.add('hidden');
            signInBtn.classList.add('text-pink-400');
            signUpBtn.classList.remove('text-pink-400');
        }
        function showSignUp() {
            signUpForm.classList.remove('hidden');
            signInForm.classList.add('hidden');
            signUpBtn.classList.add('text-pink-400');
            signInBtn.classList.remove('text-pink-400');
        }

        async function updateCounts() {
            try {
                const response = await fetch('get_counts.php');
                const data = await response.json();
                if (data.success) {
                    const cartCountElement = document.getElementById('cart-count');
                    const wishlistCountElement = document.getElementById('wishlist-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = data.cart_count;
                    }
                    if (wishlistCountElement) {
                        wishlistCountElement.textContent = data.wishlist_count;
                    }
                }
            } catch (error) {
                console.error('Error fetching counts:', error);
            }
        }

        document.addEventListener('DOMContentLoaded', updateCounts);
        // Periodically update the counts every 5 seconds for a real-time feel
        setInterval(updateCounts, 5000);
    </script>
</body>
</html>
