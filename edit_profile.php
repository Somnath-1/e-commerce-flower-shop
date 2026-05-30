<?php
session_start();
include 'includes/db.php';

// Check if the user is logged in, if not, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";
$message_type = "";

// Use prepared statement to fetch current user details securely
// Fetch mobile number as well
$stmt = $conn->prepare("SELECT name, email, mobile FROM users WHERE id=?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Check if user exists
if (!$user) {
    header("Location: my_profile.php"); // Redirect if user not found
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);

    // Server-side validation
    if (empty($name) || empty($email) || empty($mobile)) {
        $message = "All fields are required.";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $message_type = "error";
    } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $message = "Mobile number must be 10 digits.";
        $message_type = "error";
    } else {
        // Check if the new email is already taken by another user
        $stmt_check_email = $conn->prepare("SELECT id FROM users WHERE email=? AND id !=?");
        $stmt_check_email->bind_param("si", $email, $_SESSION['user_id']);
        $stmt_check_email->execute();
        $result_check_email = $stmt_check_email->get_result();

        if ($result_check_email->num_rows > 0) {
            $message = "The email address is already in use.";
            $message_type = "error";
        } else {
            // Use prepared statement to update user data securely
            $update_stmt = $conn->prepare("UPDATE users SET name=?, email=?, mobile=? WHERE id=?");
            $update_stmt->bind_param("sssi", $name, $email, $mobile, $_SESSION['user_id']);

            if ($update_stmt->execute()) {
                $message = "Profile updated successfully! 🎉";
                $message_type = "success";
                
                // Update session variables immediately
                $_SESSION['user_name'] = $name;
                
                // Update the user array for form value persistence
                $user['name'] = $name;
                $user['email'] = $email;
                $user['mobile'] = $mobile;
            } else {
                $message = "Error updating profile. Please try again.";
                $message_type = "error";
            }
            $update_stmt->close();
        }
        $stmt_check_email->close();
    }
}

include 'includes/header.php';
?>

<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 md:p-12 rounded-xl shadow-2xl w-full max-w-md">
        <h2 class="text-3xl md:text-4xl font-extrabold text-center text-pink-600 mb-6">Edit Profile</h2>

        <?php if ($message): ?>
            <div class="p-4 rounded-md mb-6 
                <?php echo ($message_type === 'success') ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                <i class="fas fa-<?php echo ($message_type === 'success') ? 'check-circle' : 'exclamation-circle'; ?> mr-2"></i>
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-2">Full Name</label>
                <input type="text" name="name" id="name" value="<?= htmlspecialchars($user['name']) ?>" class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors" required>
            </div>
            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors" required>
            </div>
            <div>
                <label for="mobile" class="block text-gray-700 font-semibold mb-2">Mobile Number</label>
                <input type="tel" name="mobile" id="mobile" value="<?= htmlspecialchars($user['mobile']) ?>" class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-pink-500 transition-colors" required pattern="[0-9]{10}">
            </div>
            
            <div class="flex flex-col md:flex-row justify-center space-y-4 md:space-y-0 md:space-x-4 mt-6">
                <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-full transition duration-300 shadow-lg px-8">
                    <i class="fas fa-save mr-2"></i> Save Changes
                </button>
                <a href="profile.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 rounded-full transition duration-300 shadow-lg text-center px-8">
                    <i class="fas fa-times-circle mr-2"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>