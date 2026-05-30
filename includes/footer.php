<footer class="bg-gray-900 text-gray-300 py-12">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-12">

            <div class="space-y-4">
                <a href="index.php" class="flex items-center space-x-2">
                    <i class="fas fa-seedling text-3xl text-pink-500"></i>
                    <h3 class="title-font text-2xl font-bold text-white">MySite</h3>
                </a>
                <p class="text-gray-400 text-sm">
                    Bringing you the best products with a touch of elegance and care.
                </p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="text-gray-400 hover:text-pink-500 transition duration-300">
                        <i class="fab fa-facebook-f text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-pink-500 transition duration-300">
                        <i class="fab fa-twitter text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-pink-500 transition duration-300">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-pink-500 transition duration-300">
                        <i class="fab fa-linkedin-in text-lg"></i>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="about.php" class="hover:text-pink-500 transition duration-300">About Us</a></li>
                    <li><a href="contact.php" class="hover:text-pink-500 transition duration-300">Contact</a></li>
                    <li><a href="product.php" class="hover:text-pink-500 transition duration-300">Shop</a></li>
                    <li><a href="faq.php" class="hover:text-pink-500 transition duration-300">FAQ</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Legal</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="privacy.php" class="hover:text-pink-500 transition duration-300">Privacy Policy</a></li>
                    <li><a href="terms.php" class="hover:text-pink-500 transition duration-300">Terms of Service</a></li>
                    <li><a href="returns.php" class="hover:text-pink-500 transition duration-300">Return Policy</a></li>
                </ul>
            </div>

            <div class="space-y-4">
                <h4 class="text-white font-semibold">Stay Updated</h4>
                <p class="text-gray-400 text-sm">
                    Subscribe to our newsletter for the latest products and offers.
                </p>
                <form action="#" method="post" class="flex flex-col space-y-2">
                    <input type="email" name="email" placeholder="Your email address" class="w-full px-4 py-2 rounded-md bg-gray-800 border border-gray-700 text-white focus:outline-none focus:border-pink-500" required>
                    <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white font-semibold py-2 rounded-md transition duration-300">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-500 text-sm">
            <p>&copy; <?= date("Y"); ?> MySite. All rights reserved.</p>
        </div>
    </div>
</footer>