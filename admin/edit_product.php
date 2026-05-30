<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$productData = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = $_POST['name'];
    $description = $_POST['description'];
    $price       = floatval($_POST['price']);
    $stock       = intval($_POST['stock']);
    $season      = $_POST['season'];
    $flower_type = $_POST['flower_type'];

    // Handle image upload
    $imageName = $productData['image']; // keep old image
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $target = "../uploads/" . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    // Update product
    $update = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=?, season=?, flower_type=? WHERE id=?");
    $update->bind_param("ssdisssi", $name, $description, $price, $stock, $imageName, $season, $flower_type, $id);

    if ($update->execute()) {
        $success = "✅ Product updated successfully!";
        // Refresh product data
        $productData = [
            'name'        => $name,
            'description' => $description,
            'price'       => $price,
            'stock'       => $stock,
            'image'       => $imageName,
            'season'      => $season,
            'flower_type' => $flower_type
        ];
    } else {
        $error = "❌ Error updating product.";
    }
}

include 'admin_header.php';
?>

<!-- Inline styling for this page -->
<style>
    .edit-product-wrapper {
        max-width: 900px;
        margin: 0 auto;
    }
    .edit-product-wrapper h2 {
        font-weight: 600;
        color: #2E7D32;
    }
    .card.edit-product-card {
        border: none;
        border-radius: 15px;
        background: #f8f9fa;
        box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    }
    .card.edit-product-card .form-label {
        font-weight: 500;
        color: #333;
    }
    .card.edit-product-card input[type="text"],
    .card.edit-product-card input[type="number"],
    .card.edit-product-card textarea,
    .card.edit-product-card select {
        border-radius: 10px;
        border: 1px solid #ddd;
        transition: border-color .3s, box-shadow .3s;
    }
    .card.edit-product-card input:focus,
    .card.edit-product-card textarea:focus,
    .card.edit-product-card select:focus {
        border-color: #4CAF50;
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

<div class="container-fluid px-4 edit-product-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Product</h2>
        <a href="manage_products.php" class="btn btn-outline-secondary">⬅ Back to Products</a>
    </div>

    <?php if (!empty($success)) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } elseif (!empty($error)) { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <div class="card edit-product-card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($productData['name']); ?>" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Price (₹)</label>
                    <input type="number" step="0.01" name="price" value="<?php echo $productData['price']; ?>" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" value="<?php echo $productData['stock']; ?>" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Current Image</label><br>
                    <?php if (!empty($productData['image'])) { ?>
                        <img src="../uploads/<?php echo $productData['image']; ?>" width="120" alt="Product Image" class="mb-2 rounded">
                    <?php } else { ?>
                        <p>No image uploaded</p>
                    <?php } ?>
                    <input type="file" name="image" class="form-control mt-2">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Season</label>
                    <select name="season" class="form-select" required>
                        <option value="">-- Select Season --</option>
                        <option value="Summer"   <?php if($productData['season']=='Summer') echo 'selected';?>>Summer</option>
                        <option value="Winter"   <?php if($productData['season']=='Winter') echo 'selected';?>>Winter</option>
                        <option value="Monsoon"  <?php if($productData['season']=='Monsoon') echo 'selected';?>>Monsoon</option>
                        <option value="All Seasons" <?php if($productData['season']=='All Seasons') echo 'selected';?>>All Seasons</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Flower Type</label>
                    <select name="flower_type" class="form-select" required>
                        <option value="">-- Select Flower Type --</option>
                        <option value="Rose"   <?php if($productData['flower_type']=='Rose') echo 'selected';?>>Rose</option>
                        <option value="Lily"   <?php if($productData['flower_type']=='Lily') echo 'selected';?>>Lily</option>
                        <option value="Tulip"  <?php if($productData['flower_type']=='Tulip') echo 'selected';?>>Tulip</option>
                        <option value="Orchid" <?php if($productData['flower_type']=='Orchid') echo 'selected';?>>Orchid</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control" required><?php echo htmlspecialchars($productData['description']); ?></textarea>
                </div>

                <div class="col-12 text-end mt-3">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-1"></i> Update Product
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
