<?php
session_start();
include 'includes/db.php'; // Ensure db.php is included first

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize the email input
    $email = trim($_POST['email']);

    // Use a prepared statement to safely check if the email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['id'];

        // Generate a secure, unique token
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));

        // Use a prepared statement to update the user's record
        $stmt_update = $conn->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE id=?");
        $stmt_update->bind_param("ssi", $token, $expires, $user_id);
        
        if ($stmt_update->execute()) {
            // --- Send Email (Example using PHP mail) ---
            $resetLink = "http://localhost/flower%20shop/reset_password.php?token=$token";
            $subject = "Password Reset Request";
            $message = "
                <html>
                <body style='font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4;'>
                    <div style='max-width: 600px; margin: auto; background-color: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);'>
                        <h2 style='text-align: center; color: #ff69b4;'>Password Reset Request</h2>
                        <p style='text-align: center; color: #555;'>We received a request to reset your password. Click the link below to continue.</p>
                        <p style='text-align: center; margin: 30px 0;'>
                            <a href='". htmlspecialchars($resetLink) ."' style='background-color: #ff69b4; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Reset Password</a>
                        </p>
                        <p style='text-align: center; color: #888; font-size: 12px;'>This link will expire in 1 hour.</p>
                    </div>
                </body>
                </html>
            ";
            $headers = "From: no-reply@yourwebsite.com\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            
            // This will only work if your server is configured to send mail
            mail($email, $subject, $message, $headers);
        }
    }
    
    // Always show the same message to prevent email enumeration
    $msg = "If an account with that email exists, a password reset link has been sent.";
}

include 'includes/header.php';
?>

<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 md:p-12 rounded-xl shadow-2xl w-full max-w-md">
        <h2 class="text-3xl md:text-4xl font-extrabold text-center text-pink-600 mb-4">Forgot Password?</h2>
        <p class="text-center text-gray-600 mb-8">
            Enter your email to receive a password reset link.
        </p>

        <?php if (!empty($msg)): ?>
            <div class="bg-blue-100 text-blue-700 p-4 rounded-md mb-6">
                <i class="fas fa-info-circle mr-2"></i> <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <form method="post" class="space-y-4">
            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input id="email" name="email" type="email" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors">
            </div>

            <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-full transition duration-300 shadow-lg">
                Send Reset Link
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>