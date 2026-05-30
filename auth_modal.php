<?php


$error = "";
$success = "";

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['form_type'] === 'login') {
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $pass  = $_POST['password'];

        $r = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' LIMIT 1");
        if ($row = mysqli_fetch_assoc($r)) {
            if (password_verify($pass, $row['password'])) {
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

    if ($_POST['form_type'] === 'register') {
        $name  = mysqli_real_escape_string($conn, trim($_POST['name']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $pass  = $_POST['password'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email address.";
        } elseif (strlen($pass) < 6) {
            $error = "Password must be at least 6 characters.";
        } else {
            $r = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email' LIMIT 1");
            if (mysqli_num_rows($r) > 0) {
                $error = "Email already registered.";
            } else {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hash')";
                if (mysqli_query($conn, $sql)) {
                    $uid = mysqli_insert_id($conn);
                    $_SESSION['user_id'] = $uid;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_name'] = $name;
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Registration failed. Try again.";
                }
            }
        }
    }
}
?>

<!-- Auth Modal -->
<div id="authModal" class="fixed inset-0 bg-black bg-opacity-60 hidden z-50 flex items-center justify-center p-4">
  <div id="authContent" class="glass rounded-xl shadow-2xl w-full max-w-md p-8 relative transform transition duration-300 ease-in-out opacity-0 scale-95" onclick="event.stopPropagation()">
    
    <!-- Close Button -->
    <button onclick="toggleAuthModal()" class="absolute top-5 right-5 text-gray-600 hover:text-pink-500 text-3xl font-bold leading-none transition">&times;</button>

    <!-- Tab Switch -->
    <div class="flex justify-center mb-8 space-x-8 text-lg font-semibold select-none">
      <div id="loginTab" class="cursor-pointer text-pink-600 border-b-2 border-pink-600 pb-1" onclick="showLogin()">Login</div>
      <div id="registerTab" class="cursor-pointer text-gray-600 hover:text-pink-600 pb-1" onclick="showRegister()">Register</div>
    </div>

    <!-- Error / Success -->
    <?php if (!empty($error)): ?>
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
      <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Login Form -->
    <form id="loginForm" method="post" class="space-y-6">
      <input type="hidden" name="form_type" value="login">
      <input type="email" name="email" placeholder="Email" class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-pink-500" required>
      <input type="password" name="password" placeholder="Password" class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-pink-500" required>
      <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white py-3 rounded-lg font-semibold transition">Login</button>
      <div class="text-center">
        <a href="forgot_password.php" class="text-sm text-pink-600 hover:underline">Forgot Password?</a>
      </div>
    </form>

    <!-- Register Form -->
    <form id="registerForm" method="post" class="space-y-6 hidden">
      <input type="hidden" name="form_type" value="register">
      <input type="text" name="name" placeholder="Full Name" class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-pink-500" required>
      <input type="email" name="email" placeholder="Email" class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-pink-500" required>
      <input type="password" name="password" placeholder="Password" class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-pink-500" required>
      <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white py-3 rounded-lg font-semibold transition">Register</button>
    </form>
  </div>
</div>

<script>
function toggleAuthModal() {
  const modal = document.getElementById('authModal');
  const content = document.getElementById('authContent');
  if (modal.classList.contains('hidden')) {
    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
      content.style.opacity = '1';
      content.style.transform = 'scale(1)';
    });
    showLogin();
  } else {
    content.style.opacity = '0';
    content.style.transform = 'scale(0.95)';
    setTimeout(() => modal.classList.add('hidden'), 300);
  }
}

function showLogin() {
  document.getElementById('loginForm').classList.remove('hidden');
  document.getElementById('registerForm').classList.add('hidden');
  document.getElementById('loginTab').classList.add('text-pink-600','border-b-2','border-pink-600');
  document.getElementById('registerTab').classList.remove('text-pink-600','border-b-2','border-pink-600');
  document.getElementById('registerTab').classList.add('text-gray-600');
}

function showRegister() {
  document.getElementById('registerForm').classList.remove('hidden');
  document.getElementById('loginForm').classList.add('hidden');
  document.getElementById('registerTab').classList.add('text-pink-600','border-b-2','border-pink-600');
  document.getElementById('loginTab').classList.remove('text-pink-600','border-b-2','border-pink-600');
  document.getElementById('loginTab').classList.add('text-gray-600');
}

// Close modal when clicking outside
document.getElementById('authModal').addEventListener('click', toggleAuthModal);
</script>

<?php include 'includes/footer.php'; ?>
