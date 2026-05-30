<?php
session_start();
include '../includes/db.php'; // go one level up if db.php is in /includes

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Fetch admin from DB
    $result = $conn->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
    $result->bind_param("s", $username);
    $result->execute();
    $admin = $result->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        // login success
        $_SESSION['admin'] = $admin['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  body {
    margin:0;
    padding:0;
    overflow:hidden;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,white,white);
    position:relative;
    font
  }
  .form-control {
  transition: background-color 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; /* smooth effect */
}

/* on hover */
.form-control:hover {
  background-color: #7f87f7ff; /* light pink */
}

/* on focus (when clicking inside) */
.form-control:focus {
  background-color: #ffe6f0; /* same light pink */
  box-shadow: 0 0 8px rgba(255, 255, 255, 0.8); /* soft white glow */
  border-color: #ec5d72; /* pink border */
  outline: none; /* remove default focus outline */
}



  /* falling flowers container */
  .falling-flowers {
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    pointer-events:none;
    z-index:0;
  }
  .btn-primary {
  background-color: #ff7eb3;          /* a soft pink base */
  border: none;
  color: white;
  padding: 12px 24px;
  font-size: 16px;
  border-radius: 6px;
  transition: 
    transform 0.4s ease,
    box-shadow 0.4s ease,
    border-radius 0.4s ease,
    background-color 0.4s ease;
}

/* “flower bloom” on hover */
.btn-primary:hover {
  transform: scale(1.1); /* grows a bit */
  border-radius: 50px;   /* petals curve */
  background-color: #4ca81eff; /* lighter pink */
  box-shadow:
    0 0 15px rgba(255, 158, 207, 0.5),
    0 0 30px rgba(255, 158, 207, 0.3),
    0 0 45px rgba(255, 158, 207, 0.2);
}




  .flower {
    position:absolute;
    width:30px;height:30px;
    background-image:url('../assets/images/rose.png'); /* use small PNG/SVG flower icon */
    background-size:contain;
    background-repeat:no-repeat;
    opacity:0.8;
    animation:fall linear infinite;
  }

  @keyframes fall {
    0%   {transform:translateY(-50px) rotate(0deg);}
    100% {transform:translateY(110vh) rotate(360deg);}
  }

  .login-box {
    position:relative;
    z-index:1; /* above flowers */
    background:black;
    padding:2rem;
    border-radius:8px;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    width:100%;
    max-width:400px;
    color:#5AA5CE;
  }
</style>
</head>
<body>

<div class="falling-flowers" id="fallingFlowers"></div>

<div class="login-box">
  <h3 class="text-center mb-3">Admin Login</h3>
  <?php if(!empty($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <label for="username" class="form-label">Username</label>
      <input type="text" name="username" id="username" class="form-control" required>
    </div>
   <div class="mb-3 position-relative">
  <label for="password" class="form-label">Password</label>
  <input type="password" name="password" id="password" class="form-control" required>

  <!-- eye icon button -->
  <button type="button" class="btn btn-sm btn-light toggle-password" 
          style="position:absolute; right:10px; top:38px; border:none;">
    <i class="bi bi-eye"></i>
  </button>
</div>

    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>
</div>

<script>
// create falling flowers
const container = document.getElementById('fallingFlowers');
const flowerCount = 15; // number of flowers at once
for (let i=0;i<flowerCount;i++) {
  const f = document.createElement('div');
  f.classList.add('flower');
  f.style.left = Math.random()*100 + 'vw';
  f.style.animationDuration = (5 + Math.random()*5) + 's';
  f.style.animationDelay = (Math.random()*5) + 's';
  f.style.transform = `rotate(${Math.random()*360}deg)`;
  container.appendChild(f);
}
</script>
<script>
document.querySelector('.toggle-password').addEventListener('click', function () {
  const passwordInput = document.getElementById('password');
  const icon = this.querySelector('i');
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    icon.classList.remove('bi-eye');
    icon.classList.add('bi-eye-slash');
  } else {
    passwordInput.type = 'password';
    icon.classList.remove('bi-eye-slash');
    icon.classList.add('bi-eye');
  }
});
</script>


</body>
</html>
