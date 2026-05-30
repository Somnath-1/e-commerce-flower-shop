<?php
// connect to database
include 'includes/db.php';  // make sure this file contains $conn

// include header if needed
// include 'includes/header.php';

$keyword = '';
if (isset($_GET['q'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['q']);
    $products = mysqli_query($conn, "SELECT * FROM products WHERE name LIKE '%$keyword%' OR description LIKE '%$keyword%'");
} else {
    $products = mysqli_query($conn, "SELECT * FROM products");
}
?>

<h2>Search Results for "<?php echo htmlspecialchars($keyword); ?>"</h2>
<div class="row">
    <?php if (mysqli_num_rows($products) > 0): ?>
        <?php while ($product = mysqli_fetch_assoc($products)): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text">₹<?php echo number_format($product['price'], 2); ?></p>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No products found.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
