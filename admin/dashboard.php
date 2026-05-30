<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Fetch data counts
$totalProducts  = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$totalOrders    = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$totalCustomers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
<style>
body {
  background:url('../assets/images/dg.jpg') no-repeat center center fixed;
  background-size: cover; /* makes the image cover full viewport */
  font-family: 'Poppins', sans-serif;
}
/* Hide default cursor */
body {
  cursor: none;
}

/* The main cursor follower */
#cursor {
  position: fixed;
  top: 0;
  left: 0;
  width: 15px;
  height: 15px;
  border-radius: 50%;
  background: rgba(255, 105, 180, 0.6); /* pink circle */
  pointer-events: none;
  transform: translate(-50%, -50%);
  z-index: 9999;
}

/* Falling flower */
.flower {
  position: fixed;
  font-size: 16px;
  pointer-events: none;
  animation: fall 1s linear forwards;
  z-index: 9998;
}

@keyframes fall {
  0% {
    opacity: 1;
    transform: translateY(0) rotate(0deg) scale(1);
  }
  100% {
    opacity: 0;
    transform: translateY(40px) rotate(360deg) scale(0.5);
  }
}

.wrapper{
  display:flex;
  min-height:100vh;
}
/* Sidebar */
.sidebar {
  width:250px;
  background:linear-gradient(180deg,#4CAF50,#2E7D32);
  color:#fff;
  flex-shrink:0;
  position: relative;
}
.sidebar h2 {
  text-align:center;
  padding:20px 0;
  font-weight:600;
}
.sidebar a {
  color:#fff;
  text-decoration:none;
  display:block;
  padding:12px 20px;
  transition:background 0.3s;
}
.sidebar a:hover {
  background:rgba(255,255,255,0.1);
}
.sidebar .logout {
  position:absolute;
  bottom:20px;
  width:100%;
}
/* Content */
.content {
  flex:1;
  padding:20px;
}
.topbar {
  background:pink;
  border-radius:12px;
  padding:15px 20px;
  margin-bottom:20px;
  box-shadow:0 2px 8px rgba(0,0,0,0.05);
  display:flex;
  justify-content:space-between;
  align-items:center;
}
/* Card container */
/* Base card */
.card {
  position: relative;
  overflow: hidden;
  border-radius: 15px;
  background: linear-gradient(145deg, #ffffff, #f3f4f6);
  cursor: pointer;
}

/* water ripple container */
.card-water {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  pointer-events: none;
  overflow: visible;
  border-radius: 15px;
  z-index: 0;
}

/* ripple wave animation */
@keyframes wave {
  0%   { background-position: 0 0, 50px 0; }
  100% { background-position: 200px 0, 250px 0; }
}

.card-body {
  position: relative;
  z-index: 1; /* keep text above water */
}


/* Depth shadow */
.card::before {
  content: "";
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  border-radius: 15px;
  box-shadow:
    0 8px 15px rgba(0, 0, 0, 0.08),
    0 15px 30px rgba(0, 0, 0, 0.05);
  z-index: -1;
}

/* Shine overlay */
.card::after {
  content: "";
  position: absolute;
  top: -75%;
  left: -50%;
  width: 50%;
  height: 250%;
  background: rgba(255, 255, 255, 0.3);
  transform: rotate(25deg);
  transition: left 0.5s ease;
  z-index: 2;
}

/* Lift + glow on hover */
.card:hover {
  transform: translateY(-10px) scale(1.03);
  box-shadow:
    0 15px 30px rgba(0, 0, 0, 0.15),
    0 20px 40px rgba(0, 0, 0, 0.1);
}

/* Shine slides across on hover */


/* Icon animation */
.card .display-4 i {
  transition: transform 0.3s ease, text-shadow 0.3s ease;
}

.card:hover .display-4 i {
  transform: rotate(15deg) scale(1.2);
  text-shadow: 0 0 10px rgba(0,0,0,0.2);
}

/* Buttons with glow */
.card .btn-outline-primary:hover {
  background-color: #007bff;
  color: #fff;
  box-shadow: 0 4px 15px rgba(0,123,255,0.4);
}
.card .btn-outline-warning:hover {
  background-color: #ffc107;
  color: #000;
  box-shadow: 0 4px 15px rgba(255,193,7,0.4);
}
.card .btn-outline-success:hover {
  background-color: #28a745;
  color: #fff;
  box-shadow: 0 4px 15px rgba(40,167,69,0.4);
}

/* ripple effect circle */
.card-water::after {
  content: "";
  position: absolute;
  top: var(--ripple-y, 50%);
  left: var(--ripple-x, 50%);
  width: 0;
  height: 0;
  pointer-events: none;
  background: rgba(236, 42, 42, 0.4);
  border-radius: 50%;
  transform: translate(-50%, -50%);
  opacity: 0;
  z-index: 1;
}

/* animate ripple */
.card-water.rippling::after {
  animation: ripple-effect 0.6s ease-out forwards;
}

@keyframes ripple-effect {
  0% {
    width: 0;
    height: 0;
    opacity: 0.6;
  }
  100% {
    width: 200px;
    height: 200px;
    opacity: 0;
  }
}
</style>
</head>
<body>

<div class="wrapper">
  <!-- Sidebar -->
  <div class="sidebar d-flex flex-column position-relative">
    <h2>🌸 Admin Panel</h2>
    <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="add_product.php"><i class="bi bi-plus-circle me-2"></i>Add Product</a>
    <a href="manage_products.php"><i class="bi bi-box-seam me-2"></i>Manage Products</a>
    <a href="manage_orders.php"><i class="bi bi-cart-check me-2"></i>Orders</a>
    <a href="manage_users.php"><i class="bi bi-people me-2"></i>Customers</a>
    <a href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a>
    <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="topbar">
      <h1 class="h4 mb-0">Welcome back, <span class="text-success">Admin</span> 👋</h1>
      <div class="d-flex align-items-center">
        <img src="../assets/images/resized-dp.jpg" class="rounded-circle me-2" alt="Admin Avatar" />
        <span class="fw-semibold">Admin</span>
      </div>
    </div>

    <div class="row g-4">
      <!-- Total Products -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 text-center">
          <div class="card-water"></div>
          <div class="card-body">
            <div class="display-4 text-primary mb-2">
              <i class="bi bi-box-seam"></i>
            </div>
            <h5 class="card-title">Total Products</h5>
            <p class="fs-3 fw-bold"><?php echo $totalProducts; ?></p>
            <a href="manage_products.php" class="btn btn-outline-primary btn-sm">Manage Products</a>
          </div>
        </div>
      </div>

      <!-- Total Orders -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 text-center">
          <div class="card-water"></div>
          <div class="card-body">
            <div class="display-4 text-warning mb-2">
              <i class="bi bi-cart-check"></i>
            </div>
            <h5 class="card-title">Total Orders</h5>
            <p class="fs-3 fw-bold"><?php echo $totalOrders; ?></p>
            <a href="manage_orders.php" class="btn btn-outline-warning btn-sm">Manage Orders</a>
          </div>
        </div>
      </div>

      <!-- Total Customers -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 text-center">
          <div class="card-water"></div>
          <div class="card-body">
            <div class="display-4 text-success mb-2">
              <i class="bi bi-people"></i>
            </div>
            <h5 class="card-title">Total Customers</h5>
            <p class="fs-3 fw-bold"><?php echo $totalCustomers; ?></p>
            <a href="manage_users.php" class="btn btn-outline-success btn-sm">Manage Users</a>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col">
        <div class="card shadow-sm border-0">
          <div class="card-water"></div>
          <div class="card-body">
            <h4 class="card-title mb-3">Quick Actions</h4>
            <a href="add_product.php" class="btn btn-primary me-2">
              <i class="bi bi-plus-circle"></i> Add New Product
            </a>
            <a href="manage_orders.php" class="btn btn-warning me-2">
              <i class="bi bi-list-check"></i> View Orders
            </a>
            <a href="manage_users.php" class="btn btn-success">
              <i class="bi bi-person-lines-fill"></i> View Customers
            </a>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /.content -->
</div><!-- /.wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.card').forEach(card => {
  const water = card.querySelector('.card-water');
  if (!water) return; // safety check

  card.addEventListener('pointerdown', e => {
    const rect = card.getBoundingClientRect();
    water.style.setProperty('--ripple-x', `${e.clientX - rect.left}px`);
    water.style.setProperty('--ripple-y', `${e.clientY - rect.top}px`);
    water.classList.remove('rippling'); // restart animation
    void water.offsetWidth; // trigger reflow
    water.classList.add('rippling');
  });
});
</script>
<script>
// custom cursor follower
const cursor = document.getElementById('cursor');
document.addEventListener('mousemove', e => {
  cursor.style.left = e.clientX + 'px';
  cursor.style.top = e.clientY + 'px';
});

// spawn flowers on move
document.addEventListener('mousemove', e => {
  const flower = document.createElement('div');
  flower.classList.add('flower');
  flower.textContent = '🌸'; // can change emoji
  flower.style.left = e.clientX + 'px';
  flower.style.top = e.clientY + 'px';
  document.body.appendChild(flower);
  setTimeout(() => flower.remove(), 1000); // remove after animation
});
</script>

<div id="cursor"></div>

</body>
</html>
<?php include 'admin_footer.php'; ?>
