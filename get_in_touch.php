<?php
// PHP logic to handle form submission
$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $user_message = htmlspecialchars(trim($_POST['message']));

    // Simple validation
    if (empty($name) || empty($email) || empty($user_message)) {
        $message = "Please fill in all required fields.";
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $message_type = 'error';
    } else {
        // Prepare email
        $to = 'bloomsbouquets@gmail.com'; // Change this to your actual email address
        $headers = "From: $name <$email>\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";

        // Email body
        $email_body = "
            <html>
            <head>
                <title>New Message from Contact Form</title>
            </head>
            <body>
                <h2>New Contact Form Submission</h2>
                <p><strong>Name:</strong> {$name}</p>
                <p><strong>Email:</strong> {$email}</p>
                <p><strong>Subject:</strong> {$subject}</p>
                <p><strong>Message:</strong></p>
                <p>{$user_message}</p>
            </body>
            </html>
        ";

        // Send the email
        if (mail($to, $subject, $email_body, $headers)) {
            $message = "Your message has been sent successfully!";
            $message_type = 'success';
        } else {
            $message = "Failed to send your message. Please try again later.";
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Get In Touch - Blooms & Bouquets</title>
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
<body class="bg-gray-100 flex flex-col min-h-screen">

    <div class="fixed top-4 left-4 z-50 bg-white bg-opacity-80 backdrop-blur-md rounded-full p-2 shadow-lg flex items-center justify-center w-16 h-16">
        <a href="index.php" aria-label="Home">
            <img src="FLORIST.PNG.jpg" alt="Blooms & Bouquets Logo" class="w-12 h-12 object-contain rounded-full" />
        </a>
    </div>

    <section class="flex-grow py-20">
        <div class="container mx-auto px-6 max-w-2xl bg-white rounded-lg shadow-xl p-8 md:p-12 mt-20">
            <h2 class="title-font text-3xl md:text-4xl font-bold text-center text-pink-600 mb-4">
                Get In Touch
            </h2>
            <p class="text-center text-gray-600 mb-8">
                We'd love to hear from you! Please fill out the form below.
            </p>

            <?php if (!empty($message)): ?>
            <div class="<?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?> p-4 mb-6 rounded-md">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="space-y-6">
                <div>
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Name</label>
                    <input type="text" id="name" name="name" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors">
                </div>
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" id="email" name="email" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors">
                </div>
                <div>
                    <label for="subject" class="block text-gray-700 font-semibold mb-2">Subject (Optional)</label>
                    <input type="text" id="subject" name="subject" class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors">
                </div>
                <div>
                    <label for="message" class="block text-gray-700 font-semibold mb-2">Message</label>
                    <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors"></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" class="inline-flex items-center justify-center bg-pink-600 text-white font-semibold px-10 py-4 rounded-full shadow-lg transform transition duration-300 hover:scale-105 hover:bg-pink-700">
                        Send Message <i class="fas fa-paper-plane ml-3"></i>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <footer class="bg-gray-900 text-gray-300 py-16 relative overflow-hidden mt-auto">
        <div class="absolute inset-0 bg-gradient-to-tr from-pink-900 via-purple-900 to-indigo-900 opacity-80 pointer-events-none"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div>
                    <div class="flex items-center mb-5">
                        <div class="w-12 h-12 bg-gradient-to-tr from-pink-500 to-purple-600 rounded-full flex items-center justify-center mr-4 shadow-lg">
                            <img src="FLORIST.PNG.jpg" alt="Logo" class="w-8 h-8 object-contain rounded-full" />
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