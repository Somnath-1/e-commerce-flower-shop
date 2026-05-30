<?php
// No PHP logic needed here currently
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Blooms & Bouquets - CTA, Footer & Fixed Logo</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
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
<body class="bg-white relative">

    <!-- Fixed Logo at Top-Left Corner -->
    <div class="fixed top-4 left-4 z-50 bg-white bg-opacity-80 backdrop-blur-md rounded-full p-2 shadow-lg flex items-center justify-center w-16 h-16">
        <a href="index.php" aria-label="Home">
            <img src="FLORIST.PNG.jpg" alt="Blooms & Bouquets Logo" class="w-12 h-12 object-contain rounded-full" />
        </a>
    </div>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-pink-500 via-rose-500 to-purple-600 text-white relative overflow-hidden">
        <!-- Decorative floating circles -->
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-pink-400 rounded-full opacity-30 animate-pulse mix-blend-multiply filter blur-xl"></div>
        <div class="absolute -bottom-20 -right-20 w-72 h-72 bg-rose-400 rounded-full opacity-20 animate-pulse mix-blend-multiply filter blur-2xl"></div>

        <div class="container mx-auto px-6 text-center relative z-10">
            <h2 class="title-font text-4xl md:text-5xl font-extrabold mb-6 drop-shadow-lg">
                Ready to <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-300 via-pink-500 to-purple-600">Bloom With Us?</span>
            </h2>
            <p class="text-xl md:text-2xl mb-10 max-w-3xl mx-auto tracking-wide drop-shadow-md">
                Join thousands of satisfied customers who have experienced the Blooms & Bouquets difference
            </p>
            <div  class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="product.php" class="inline-flex items-center justify-center bg-white text-pink-600 font-semibold px-10 py-4 rounded-full shadow-lg transform transition duration-300 hover:scale-110 hover:shadow-2xl hover:bg-pink-50">
                    <i class="fas fa-shopping-bag mr-3 text-xl"></i> Shop Now
                </a>
                <a href="chat_w_us.php" class="inline-flex items-center justify-center border-2 border-white text-white font-semibold px-10 py-4 rounded-full shadow-lg transform transition duration-300 hover:scale-110 hover:shadow-2xl hover:bg-white hover:text-pink-600">
                    <i class="fas fa-comment-alt mr-3 text-xl"></i> Chat With Us
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-16 relative overflow-hidden">
        <!-- Subtle gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-tr from-pink-900 via-purple-900 to-indigo-900 opacity-80 pointer-events-none"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div>
                    <div class="flex items-center mb-5">
                        <div class="w-12 h-12 bg-gradient-to-tr from-pink-500 to-purple-600 rounded-full flex items-center justify-center mr-4 shadow-lg">
                            <img src="FLORIST.PNG.jpg" alt="Logo"  class="w-8 h-8 object-contain rounded-full" />
                        </div>

                        <h3 class="title-font text-2xl font-extrabold text-white">Blooms & Bouquets</h3>
                    </div>
                    <p class="text-gray-400 leading-relaxed">
                        Making every moment special with beautiful flowers since 2010. We bring nature’s beauty right to your doorstep.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-semibold text-xl mb-6 border-b border-pink-600 pb-2">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="index.php" class="hover:text-pink-400 transition duration-200">Home</a></li>
                        <li><a href="product.php" class="hover:text-pink-400 transition duration-200">Shop</a></li>
                        <li><a href="about.php" class="hover:text-pink-400 transition duration-200">About</a></li>
                        <li><a href="get_in_touch.php" class="hover:text-pink-400 transition duration-200">Get In Touch</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold text-xl mb-6 border-b border-pink-600 pb-2">Contact Info</h4>
                    <ul class="space-y-4 text-gray-400">
                        <li class="flex items-center gap-3">
                            <i class="fas fa-map-marker-alt text-pink-500 text-lg"></i>
                            North 24th Parganas,Belgharia 700058
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-phone text-pink-500 text-lg"></i>
                            +91 8348410109
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-envelope text-pink-500 text-lg"></i>
                            bloomsbouquets@gmail.com
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold text-xl mb-6 border-b border-pink-600 pb-2">Follow Us</h4>
                    <div class="flex space-x-6 text-gray-400">
                        <a href="#" class="hover:text-pink-400 transition duration-200 text-3xl" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="hover:text-pink-400 transition duration-200 text-3xl" aria-label="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="hover:text-pink-400 transition duration-200 text-3xl" aria-label="Pinterest">
                            <i class="fab fa-pinterest"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-pink-700 mt-12 pt-8 text-center text-gray-500 select-none">
                <p>&copy; 2025 Blooms & Bouquets. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>