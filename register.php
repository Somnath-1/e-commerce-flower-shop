<?php
session_start();

// Include database connection
include 'includes/db.php';

// Initialize error variable
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize user input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $pass = $_POST['password'];

    // Input validation
    if (empty($name) || empty($email) || empty($pass) || empty($mobile)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $error = "Mobile number must be 10 digits.";
    } elseif (strlen($pass) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Use prepared statements to prevent SQL injection
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result = $stmt_check->get_result();

        if ($result->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Hash the password for security
            $hash = password_hash($pass, PASSWORD_DEFAULT);

            // Insert new user into the database
            $stmt_insert = $conn->prepare("INSERT INTO users (name, email, password, mobile) VALUES (?, ?, ?, ?)");
            $stmt_insert->bind_param("ssss", $name, $email, $hash, $mobile);

            if ($stmt_insert->execute()) {
                $uid = $stmt_insert->insert_id;
                $_SESSION['user_id'] = $uid;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $name;
                header("Location: index.php");
                exit;
            } else {
                $error = "Registration failed. Please try again.";
            }

            $stmt_insert->close();
        }
        $stmt_check->close();
    }
}

// Include header file after PHP logic
include 'includes/header.php';
?>

<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 md:p-12 rounded-xl shadow-2xl w-full max-w-md">
        <h2 class="text-3xl md:text-4xl font-extrabold text-center text-pink-600 mb-6">Create Account</h2>

        <?php if (!empty($error)): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded-md mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i> <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form method="post" class="space-y-4">
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-2">Full Name</label>
                <input id="name" name="name" type="text" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>
            
            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input id="email" name="email" type="email" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div>
                <label for="mobile" class="block text-gray-700 font-semibold mb-2">Mobile Number</label>
                <input id="mobile" name="mobile" type="tel" pattern="[0-9]{10}" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors" value="<?php echo isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : ''; ?>">
            </div>

            <div>
                <label for="password" class="block text-gray-700 font-semibold mb-2">Password</label>
                <input id="password" name="password" type="password" required class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors">
            </div>

            <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-full transition duration-300 shadow-lg">
                Register
            </button>
        </form>

        <p class="text-center text-gray-600 mt-6">
            Already have an account? <a href="login.php" class="text-pink-600 hover:text-pink-800 font-semibold transition-colors">Log In</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>