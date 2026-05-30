<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Updated query to also get the mobile number
$stmt = $conn->prepare("SELECT name, email, mobile FROM users WHERE id=?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "<p>User not found.</p>";
    include 'includes/footer.php';
    exit;
}

include 'includes/header.php';
?>

<div class="container mx-auto px-6 py-12">
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden md:max-w-2xl">
        <div class="p-8">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-6">Your Profile</h2>

            <div class="flex flex-col items-center space-y-4">
                <i class="fas fa-user-circle text-6xl text-pink-500"></i>
                <h3 class="text-2xl font-semibold text-gray-700"><?= htmlspecialchars($user['name']) ?></h3>
            </div>

            <div class="mt-8 space-y-4">
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-envelope text-pink-500 text-xl"></i>
                    <p class="text-gray-600 font-medium">
                        <strong>Email:</strong> <?= htmlspecialchars($user['email']) ?>
                    </p>
                </div>
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-phone-alt text-pink-500 text-xl"></i>
                    <p class="text-gray-600 font-medium">
                        <strong>Mobile:</strong> <?= htmlspecialchars($user['mobile']) ?>
                    </p>
                </div>
            </div>

            <div class="mt-10 flex flex-col md:flex-row justify-center space-y-4 md:space-y-0 md:space-x-6">
                <a href="my_orders.php" class="bg-pink-500 text-white px-6 py-3 rounded-full font-semibold text-center transition duration-300 hover:bg-pink-600 shadow-md">
                    <i class="fas fa-receipt mr-2"></i> My Orders
                </a>
                <a href="edit_profile.php" class="bg-purple-600 text-white px-6 py-3 rounded-full font-semibold text-center transition duration-300 hover:bg-purple-700 shadow-md">
                    <i class="fas fa-edit mr-2"></i> Edit Profile
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>