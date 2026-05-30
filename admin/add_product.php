<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $price       = floatval($_POST['price']);
    $stock       = intval($_POST['stock']);
    $desc        = mysqli_real_escape_string($conn, $_POST['description']);
    $season      = mysqli_real_escape_string($conn, $_POST['season']);
    $flower_type = mysqli_real_escape_string($conn, $_POST['flower_type']);

    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
    }

    $conn->query("INSERT INTO products (name, description, price, stock, image, season, flower_type) 
                  VALUES ('$name', '$desc', $price, $stock, '$image', '$season', '$flower_type')");

    $message = "✅ Product added successfully!";
}

include 'admin_header.php';
?>

<!-- custom CSS for this page -->
<style>
    .add-product-wrapper {
        max-width: 900px;
        margin: 0 auto;
    }
    .add-product-wrapper h2 {
        font-weight: 600;
        color: #2E7D32;
    }
    .card.add-product-card {
        border: none;
        border-radius: 15px;
        background: #809ebdff;
        box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    }
    .card.add-product-card .form-label {
        font-weight: 500;
        color: #333;
    }
    .card.add-product-card input[type="text"],
    .card.add-product-card input[type="number"],
    .card.add-product-card textarea,
    .card.add-product-card select {
        border-radius: 10px;
        border: 1px solid #f7f5f5ff;
        transition: border-color .3s, box-shadow .3s;
    }
    .card.add-product-card input:focus,
    .card.add-product-card textarea:focus,
    .card.add-product-card select:focus {
        border-color: #25dc2cff;
        box-shadow: 0 0 0 0.2rem rgba(76,175,80,.25);
    }
    .btn-success {
        background: linear-gradient(90deg,#4CAF50,#2E7D32);
        border: none;
        border-radius: 10px;
        padding: .6rem 2rem;
        font-weight: 600;
    }
    .btn-success:hover {
        background: linear-gradient(90deg,#2E7D32,#4CAF50);
    }
</style>

<div class="container-fluid px-4 add-product-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Add New Product</h2>
        <a href="manage_products.php" class="btn btn-outline-secondary">⬅ Back to Products</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card add-product-card">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Price (₹)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Season</label>
                    <select name="season" class="form-select" required>
                        <option value="">-- Select Season --</option>
                        <option value="Summer">Summer</option>
                        <option value="Winter">Winter</option>
                        <option value="Monsoon">Monsoon</option>
                        <option value="All Seasons">All Seasons</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Flower Type</label>
                    <select name="flower_type" class="form-select" required>
                        <option value="">-- Select Flower Type --</option>
                        <option value="Rose">Rose</option>
                        <option value="Lily">Lily</option>
                        <option value="Tulip">Tulip</option>
                        <option value="Orchid">Orchid</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control"></textarea>
                </div>

                <div class="col-12 text-end mt-3">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-plus-circle me-1"></i> Add Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
