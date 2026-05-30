<?php
// PHP Script at the top of the file to handle form submissions.

// Start a session to simulate user login and store address data
session_start();

// Include the separate database connection file
require_once 'db.php';

// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check which button was clicked based on the 'action' input
    $action = $_POST['action'];

    $message = "";

    // Action: Save a new address
    if ($action == "save_address") {
        // Retrieve address data from the form
        $street = $_POST['street'] ?? '';
        $city = $_POST['city'] ?? '';
        $state = $_POST['state'] ?? '';
        $zip = $_POST['zip'] ?? '';
        // New: Retrieve the mobile number
        $mobileNo = $_POST['mobile_no'] ?? '';

        // Validate the address data (basic check for non-empty fields)
        // New: Validate the mobile number field
        if (!empty($street) && !empty($city) && !empty($state) && !empty($zip) && !empty($mobileNo)) {
            // Use prepared statements to prevent SQL injection
            // New: Add mobile_no to the INSERT query
            $stmt = $conn->prepare("INSERT INTO addresses (street, city, state, zip, mobile_no) VALUES (?, ?, ?, ?, ?)");
            // New: Bind the mobile number parameter
            $stmt->bind_param("sssss", $street, $city, $state, $zip, $mobileNo);

            if ($stmt->execute()) {
                $message = "Your address and mobile number have been saved successfully.";
                // Store the saved address and mobile number in a session for demonstration
                $_SESSION['user_address'] = [
                    'street' => $street,
                    'city' => $city,
                    'state' => $state,
                    'zip' => $zip,
                    'mobile_no' => $mobileNo,
                ];
            } else {
                $message = "Error saving your address: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Please fill in all address fields.";
        }

    // Action: Process 'Buy Now' or 'Place Order'
    } elseif ($action == "buy_now" || $action == "place_order") {
        // Check if a user address is already saved
        if (isset($_SESSION['user_address'])) {
            // Use prepared statements to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO orders (product_name, amount) VALUES (?, ?)");
            $productName = 'Elegant Smartwatch';
            $amount = 249.99;
            $stmt->bind_param("sd", $productName, $amount);

            if ($stmt->execute()) {
                if ($action == "buy_now") {
                    $message = "Your order is being processed and will be shipped to the address shown.";
                } else {
                    $message = "Your order has been placed successfully. Thank you!";
                }
            } else {
                $message = "Error placing your order: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Please save your address first before placing an order.";
        }
    }

    // Close the database connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Now & Place Order</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 90%;
            text-align: center;
        }
    </style>
</head>

<body>
    <!-- Main Container -->
    <div class="container mx-auto p-4 sm:p-8 flex flex-col items-center">
        <!-- Display PHP message if available -->
        <?php if (!empty($message)) : ?>
            <div id="php-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4 w-full max-w-lg" role="alert">
                <span class="block sm:inline"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Product Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 w-full max-w-lg">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Product Details</h1>
            <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6">
                <!-- Image Placeholder -->
                <div class="w-28 h-28 sm:w-36 sm:h-36 bg-gray-200 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0">
                    <span class="text-gray-500 text-sm text-center">Product Image</span>
                </div>
                <!-- Product Info -->
                <div class="text-center sm:text-left">
                    <h2 class="text-xl font-semibold text-gray-800">Elegant Smartwatch</h2>
                    <p class="text-gray-500 mt-1">Sleek design with advanced features.</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">$249.99</p>
                </div>
            </div>
        </div>

        <!-- Address Section -->
        <div id="address-section" class="bg-white rounded-xl shadow-lg p-6 mb-8 w-full max-w-lg">
            <?php if (isset($_SESSION['user_address'])) : ?>
                <!-- Display saved address -->
                <div id="display-address-div">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-700">Delivery Address</h3>
                        <button type="button" id="edit-address-btn" class="text-indigo-600 font-medium hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 rounded-md">
                            Edit
                        </button>
                    </div>
                    <p id="address-text" class="text-gray-600 leading-relaxed">
                        <?php echo htmlspecialchars($_SESSION['user_address']['street']); ?><br>
                        <?php echo htmlspecialchars($_SESSION['user_address']['city']); ?>, <?php echo htmlspecialchars($_SESSION['user_address']['state']); ?> <?php echo htmlspecialchars($_SESSION['user_address']['zip']); ?><br>
                        <?php echo htmlspecialchars($_SESSION['user_address']['mobile_no']); ?>
                    </p>
                </div>
            <?php else : ?>
                <!-- Address form for new users -->
                <div id="address-form-div">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Add a New Address</h3>
                    <form id="address-form" action="" method="POST">
                        <input type="hidden" name="action" value="save_address">
                        <div class="space-y-4">
                            <div>
                                <label for="street" class="block text-sm font-medium text-gray-700">Street Address</label>
                                <input type="text" id="street" name="street" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="city" class="block text-sm font-medium text-gray-700">City</label>
                                    <input type="text" id="city" name="city" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="state" class="block text-sm font-medium text-gray-700">State</label>
                                    <input type="text" id="state" name="state" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="zip" class="block text-sm font-medium text-gray-700">ZIP Code</label>
                                    <input type="text" id="zip" name="zip" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <!-- New: Mobile number input field -->
                                <div>
                                    <label for="mobile_no" class="block text-sm font-medium text-gray-700">Mobile Number</label>
                                    <input type="tel" id="mobile_no" name="mobile_no" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                            <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Save Address
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <!-- Action Buttons inside a form -->
        <form action="" method="POST" class="w-full max-w-lg">
            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 w-full">
                <!-- The 'action' input tells the PHP script which button was clicked -->
                <input type="hidden" id="action-input" name="action" value="">

                <button type="button" id="buy-now-btn" class="w-full sm:w-1/2 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Buy Now
                </button>
                <button type="button" id="place-order-btn" class="w-full sm:w-1/2 px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg shadow-md hover:bg-gray-300 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                    Place Order
                </button>
            </div>
        </form>
    </div>

    <!-- Custom Message Modal -->
    <div id="message-modal" class="modal-overlay hidden">
        <div class="modal-content">
            <h4 id="modal-title" class="text-xl font-bold mb-2"></h4>
            <p id="modal-message" class="text-gray-600 mb-4"></p>
            <button id="modal-close-btn" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Close
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form');
            const buyNowBtn = document.getElementById('buy-now-btn');
            const placeOrderBtn = document.getElementById('place-order-btn');
            const actionInput = document.getElementById('action-input');
            const editAddressBtn = document.getElementById('edit-address-btn');
            const messageModal = document.getElementById('message-modal');
            const modalTitle = document.getElementById('modal-title');
            const modalMessage = document.getElementById('modal-message');
            const modalCloseBtn = document.getElementById('modal-close-btn');
            const phpMessage = document.getElementById('php-message');

            // Function to show the custom message modal
            function showMessageModal(title, message) {
                modalTitle.textContent = title;
                modalMessage.textContent = message;
                messageModal.classList.remove('hidden');
            }

            // Function to close the custom message modal
            function hideMessageModal() {
                messageModal.classList.add('hidden');
            }

            // Check if there is a PHP message to display
            if (phpMessage) {
                 const message = phpMessage.querySelector('span').textContent;
                 showMessageModal("Order Status", message);
            }

            // Event listener for the "Buy Now" button
            buyNowBtn.addEventListener('click', () => {
                actionInput.value = "buy_now";
                form.submit();
            });

            // Event listener for the "Place Order" button
            placeOrderBtn.addEventListener('click', () => {
                actionInput.value = "place_order";
                form.submit();
            });

            // Event listener for the "Edit Address" button
            if(editAddressBtn) {
              editAddressBtn.addEventListener('click', () => {
                  showMessageModal("Edit Address", "Please return to the address page to make changes.");
              });
            }

            // Event listener for the modal's close button
            modalCloseBtn.addEventListener('click', hideMessageModal);
        });
    </script>
</body>

</html>
