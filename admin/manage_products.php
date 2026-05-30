<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

// collect filter values from query string
$selectedSeason = $_GET['season'] ?? '';
$selectedType   = $_GET['type'] ?? '';

// build query with filters
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
if ($selectedSeason !== '') {
    $sql .= " AND season=?";
    $params[] = $selectedSeason;
}
if ($selectedType !== '') {
    $sql .= " AND flower_type=?";
    $params[] = $selectedType;
}
$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);

// bind params dynamically
if (count($params) === 1) {
    $stmt->bind_param("s", $params[0]);
} elseif (count($params) === 2) {
    $stmt->bind_param("ss", $params[0], $params[1]);
}

$stmt->execute();
$products = $stmt->get_result();

// get distinct seasons and flower types for dropdowns
$seasonList = $conn->query("SELECT DISTINCT season FROM products")->fetch_all(MYSQLI_ASSOC);
$typeList   = $conn->query("SELECT DISTINCT flower_type FROM products")->fetch_all(MYSQLI_ASSOC);

include 'admin_header.php';
?>

<h2 class="mb-3">Manage Products</h2>
<a href="add_product.php" class="btn btn-success mb-3">➕ Add New Product</a>

<!-- Filters -->
<form method="GET" class="row g-3 mb-4">
  <div class="col-md-4">
    <label class="form-label fw-semibold">Filter by Season</label>
    <select name="season" class="form-select">
      <option value="">All Seasons</option>
      <?php foreach ($seasonList as $s): ?>
        <option value="<?php echo htmlspecialchars($s['season']); ?>" 
          <?php if ($selectedSeason === $s['season']) echo 'selected'; ?>>
          <?php echo htmlspecialchars($s['season']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label fw-semibold">Filter by Flower Type</label>
    <select name="type" class="form-select">
      <option value="">All Types</option>
      <?php foreach ($typeList as $t): ?>
        <option value="<?php echo htmlspecialchars($t['flower_type']); ?>" 
          <?php if ($selectedType === $t['flower_type']) echo 'selected'; ?>>
          <?php echo htmlspecialchars($t['flower_type']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-4 d-flex align-items-end">
    <button type="submit" class="btn btn-primary me-2"><i class="bi bi-filter"></i> Apply</button>
    <a href="manage_products.php" class="btn btn-secondary"><i class="bi bi-arrow-repeat"></i> Reset</a>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-hover align-middle shadow-sm">
    <thead class="table-success">
      <tr>
        <th>#</th>
        <th>Image</th>
        <th>Name</th>
        <th>Season</th>
        <th>Flower Type</th>
        <th>Price (₹)</th>
        <th>Stock</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php while ($row = $products->fetch_assoc()) { ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td>
          <?php if (!empty($row['image'])) { ?>
            <img src="../uploads/<?php echo $row['image']; ?>" class="img-thumbnail" style="width:60px;height:60px;object-fit:cover;">
          <?php } else { ?>
            <span class="text-muted">No image</span>
          <?php } ?>
        </td>
        <td class="fw-semibold"><?php echo htmlspecialchars($row['name']); ?></td>
        <td><span class="badge bg-primary"><?php echo htmlspecialchars($row['season']); ?></span></td>
        <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($row['flower_type']); ?></span></td>
        <td>₹<?php echo number_format($row['price'],2); ?></td>
        <td>
          <?php if ($row['stock'] > 0) { ?>
            <span class="badge bg-success"><?php echo $row['stock']; ?></span>
          <?php } else { ?>
            <span class="badge bg-danger">Out</span>
          <?php } ?>
        </td>
        <td>
          <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
            <i class="bi bi-pencil-square"></i>
          </a>
          <a href="delete_product.php?id=<?php echo $row['id']; ?>" 
             class="btn btn-sm btn-outline-danger"
             onclick="return confirm('Are you sure you want to delete this product?');">
             <i class="bi bi-trash"></i>
          </a>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>

<?php include 'admin_footer.php'; ?>
