<?php
include 'includes/header.php';

$token = $_GET['token'] ?? '';
$valid = false;

if (!empty($token)) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expires > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $valid = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid) {
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE reset_token=?");
    $stmt->bind_param("ss", $password, $token);
    $stmt->execute();
    $success = "Your password has been reset. <a href='login.php'>Login</a>";
}
?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-lg p-4 border-0 rounded-3">
      <h3 class="mb-3 text-center text-success">Reset Password</h3>

      <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php elseif (!$valid): ?>
        <div class="alert alert-danger">Invalid or expired token.</div>
      <?php else: ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="confirm_password" required>
          </div>
          <button type="submit" class="btn btn-success w-100">Reset Password</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
