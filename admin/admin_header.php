<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
<style>
/* Full height wrapper */
.wrapper { display:flex; min-height:100vh; font-family: 'Poppins', sans-serif; }
/* Sidebar */
.sidebar {
    width: 250px;
    background: linear-gradient(180deg, #8bc34a, #4caf50);
    color:#fff;
    flex-shrink:0;
    position: relative;
    transition: 0.3s;
}
.sidebar h2 {
    text-align:center;
    padding:20px 0;
    font-weight:600;
    font-size:1.8rem;
    letter-spacing:1px;
}
.sidebar a {
    color:#fff;
    text-decoration:none;
    display:block;
    padding:12px 20px;
    font-weight:500;
    border-left: 4px solid transparent;
    transition: all 0.3s;
}
.sidebar a:hover {
    background: rgba(255,255,255,0.1);
    border-left: 4px solid #fff;
    padding-left:16px;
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
    position: relative;
    background: linear-gradient(145deg, #f5f5f5, #e0f7fa);
}
/* Topbar */
.topbar {
    background: linear-gradient(90deg, #ff4081, #ff80ab);
    padding: 15px 20px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    margin-bottom: 25px;
    font-weight:600;
}
.topbar img {
    border: 2px solid #fff;
}
/* Custom cursor */
#cursor {
    position: fixed;
    top:0; left:0;
    width:18px; height:18px;
    border-radius:50%;
    background: rgba(255,105,180,0.7);
    pointer-events:none;
    transform: translate(-50%,-50%);
    z-index:9999;
    transition: width 0.2s ease, height 0.2s ease;
}
/* Flower effect */
.flower {
    position: fixed;
    font-size:18px;
    pointer-events:none;
    animation: fall 1.2s linear forwards;
    z-index:9998;
}
@keyframes fall {
    0% { opacity:1; transform: translateY(0) rotate(0deg) scale(1); }
    100% { opacity:0; transform: translateY(60px) rotate(360deg) scale(0.5); }
}
/* Floating background circles */
.bg-circle {
    position: absolute;
    border-radius:50%;
    background: rgba(255, 105, 180, 0.15);
    z-index:0;
    animation: float 6s infinite ease-in-out;
}
@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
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
      <h1 class="h4 mb-0">
        Welcome back, <span class="text-light"><?php echo $_SESSION['admin'] ?? 'Admin'; ?></span> 👋
      </h1>
      <div class="d-flex align-items-center">
        <img src="../assets/images/resized-dp.jpg" class="rounded-circle me-2" alt="Admin Avatar" />
        <span class="fw-semibold"><?php echo $_SESSION['admin'] ?? 'Admin'; ?></span>
      </div>
    </div>

    <!-- Optional: floating background circles -->
    <div class="bg-circle" style="width:150px; height:150px; top:50px; left:200px;"></div>
    <div class="bg-circle" style="width:100px; height:100px; top:200px; left:600px;"></div>
    <div class="bg-circle" style="width:120px; height:120px; top:400px; left:400px;"></div>

    <!-- Custom cursor -->
    <div id="cursor"></div>
    <script>
    const cursor = document.getElementById('cursor');
    document.addEventListener('mousemove', e => {
      cursor.style.left = e.clientX + 'px';
      cursor.style.top = e.clientY + 'px';
    });

    // Flower effect
    document.addEventListener('mousemove', e => {
      const flower = document.createElement('div');
      flower.className = 'flower';
      flower.textContent = '🌸';
      flower.style.left = e.clientX + 'px';
      flower.style.top = e.clientY + 'px';
      document.body.appendChild(flower);
      setTimeout(() => flower.remove(), 1200);
    });
    </script>
