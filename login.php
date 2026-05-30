<?php
session_start();
include 'includes/header.php';

// Initialize error variable
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $_POST['email']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row) {
        if (password_verify($_POST['password'], $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_name'] = $row['name'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No user found with that email.";
    }
}
?>

<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 md:p-12 rounded-xl shadow-2xl w-full max-w-md">
        <h2 class="text-3xl md:text-4xl font-extrabold text-center text-pink-600 mb-6">Welcome Back!</h2>

        <?php if (!empty($error)): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded-md mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i> <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form method="post" class="space-y-4">
            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input id="email" name="email" type="email" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div>
                <label for="password" class="block text-gray-700 font-semibold mb-2">Password</label>
                <input id="password" name="password" type="password" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors">
            </div>

            <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-full transition duration-300 shadow-lg">
                Login
            </button>
            
            <div class="flex justify-between items-center text-sm mt-4">
                <a href="forgot_password.php" class="text-gray-600 hover:text-pink-600 transition-colors">Forgot Password?</a>
                <a href="register.php" class="text-pink-600 hover:text-pink-800 font-semibold transition-colors">Create Account</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>