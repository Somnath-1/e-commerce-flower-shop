<?php
// product.php
session_start();
include 'includes/db.php';

// Sanitize and get all filter and search query from URL parameters
$filter_category = isset($_GET['category']) ? htmlspecialchars($_GET['category']) : '';
$filter_season = isset($_GET['season']) ? htmlspecialchars($_GET['season']) : '';
$filter_flower_type = isset($_GET['flower_type']) ? htmlspecialchars($_GET['flower_type']) : '';
$filter_flower_color = isset($_GET['flower_color']) ? htmlspecialchars($_GET['flower_color']) : '';
$search_query = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';

/**
 * Builds a URL with new or updated query parameters, preserving existing ones.
 * @param array $newParams An associative array of new parameters to add or update.
 * @return string The new URL with the updated query string.
 */
function buildUrl($newParams) {
    // Get the current URL's query parameters
    $existingParams = $_GET;
    // Merge new parameters, overwriting existing ones
    $mergedParams = array_merge($existingParams, $newParams);
    // Remove any parameters with empty values
    $cleanedParams = array_filter($mergedParams, function($value) {
        return $value !== '';
    });
    // Build the new query string
    return '?' . http_build_query($cleanedParams);
}

// --- PHP Code for Cart and Wishlist Counts ---
// Calculate total items in the cart from the session
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

// Fetch wishlist count from the database
// Note: This assumes a user is logged in and their ID is stored in a session
$wishlist_count = 0;
// You should replace this with the actual logged-in user ID, from a session for example
$user_id = 1;
$count_sql = "SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?";
$count_stmt = $conn->prepare($count_sql);
if ($count_stmt) {
    $count_stmt->bind_param("i", $user_id);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result()->fetch_assoc();
    $wishlist_count = $count_result['total'];
    $count_stmt->close();
}
// --- End of Count Code ---

// --- Fetch all distinct filter values from the database ---
$filter_data = [];
$columns_to_fetch = ['category', 'season', 'flower_type', 'flower_color'];
foreach ($columns_to_fetch as $column) {
    $sql = "SELECT DISTINCT `$column` FROM `products` ORDER BY `$column` ASC";
    $result = mysqli_query($conn, $sql);
    $values = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (!empty($row[$column])) {
                $values[] = $row[$column];
            }
        }
    }
    $filter_data[$column] = $values;
}
// --- End of filter value fetching ---

// Base SQL query to fetch products
$sql = "SELECT * FROM `products` WHERE 1=1";
$params = [];
$param_types = '';

// Add filters based on URL parameters
if (!empty($filter_category) && $filter_category !== 'all') {
    $sql .= " AND `category` = ?";
    $param_types .= 's';
    $params[] = $filter_category;
}
if (!empty($filter_season) && $filter_season !== 'all') {
    $sql .= " AND `season` = ?";
    $param_types .= 's';
    $params[] = $filter_season;
}
if (!empty($filter_flower_type) && $filter_flower_type !== 'all') {
    $sql .= " AND `flower_type` = ?";
    $param_types .= 's';
    $params[] = $filter_flower_type;
}
if (!empty($filter_flower_color) && $filter_flower_color !== 'all') {
    $sql .= " AND `flower_color` = ?";
    $param_types .= 's';
    $params[] = $filter_flower_color;
}

if (!empty($search_query)) {
    $sql .= " AND (`name` LIKE ? OR `description` LIKE ?)";
    $param_types .= 'ss';
    $searchTerm = '%' . $search_query . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Prepare and execute the query
$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($param_types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Fallback for failed prepared statement (for debugging)
    $result = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Blooms & Bouquets - Our Shop</title>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        @import url(
        "https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        );

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background-color: #e32e887a;
            color: #333;
            line-height: 1.6;
            padding-top: 80px;
        }

        .title-font {
            font-family: "Playfair Display", serif;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header.fixed {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 50;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        header.fixed .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
        }

        .logo-container {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 2px solid white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            flex-shrink: 0;
        }

        .logo-image {
            width: 80%;
            height: 80%;
            object-fit: contain;
            border-radius: 50%;
        }

        .logo-fallback {
            display: none;
            color: white;
            font-size: 24px;
            align-items: center;
            justify-content: center;
            display: flex;
        }

        header.fixed h1.title-font {
            font-family: "Playfair Display", serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: black;
            margin-left: 0.75rem;
        }

        nav.desktop-nav {
            display: none;
            align-items: center;
            gap: 2rem;
        }

        nav.desktop-nav a {
            color: black;
            text-decoration: none;
            transition: color 0.2s;
            font-weight: 500;
        }

        nav.desktop-nav a:hover {
            color: #ef0c0cff;
        }

        .header-icons {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .header-icons form {
            margin: 0;
            position: relative;
        }
        
        .header-icons input[type="search"] {
            border: 1px solid #ccc;
            padding: 8px 12px;
            padding-right: 40px; /* Make space for the icon */
            border-radius: 20px;
            background-color: rgba(255,255,255,0.7);
            transition: all 0.3s ease;
            width: 150px;
        }
        
        .header-icons .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
            cursor: pointer;
        }
        
        .header-icons input[type="search"]:focus {
            outline: none;
            border-color: #ff9a9e;
            box-shadow: 0 0 5px rgba(255, 154, 158, 0.5);
        }

        .header-icons a,
        .header-icons button {
            background: none;
            border: none;
            color: black;
            cursor: pointer;
            font-size: 1.25rem;
            transition: color 0.2s;
            position: relative;
            text-decoration: none; /* For the new a tag */
        }

        .header-icons a:hover,
        .header-icons button:hover {
            color: #e11017ff;
        }

        .header-icons a span,
        .header-icons button span {
            position: absolute;
            top: -0.5rem;
            right: -0.5rem;
            background: #ff69b4;
            color: black;
            font-size: 0.625rem;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .hero-video {
    /* Full viewport height for a grand, impactful look */
    height: 40vh;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: #fff; /* White text for better contrast */
    position: relative;
    overflow: hidden; /* Ensures content stays within the section */
}

.hero-video-background {
    /* Make the video a full-screen background */
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover; /* Ensures video covers the entire space */
    z-index: 1;
}

.hero-video::before {
    /* Video overlay to make text more readable */
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(132, 108, 108, 0.4); /* Dark overlay */
    z-index: 2;
}

.hero-content {
    position: relative;
    z-index: 3; /* Ensures content is on top of the video and overlay */
    padding: 20px;
    background: rgba(251, 236, 236, 0);
    backdrop-filter: blur(2px); /* Subtle blur effect */
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}

.hero-title {
    font-family: "Playfair Display", serif;
    font-size: 4rem;
    font-weight: 700;
    color: #ffffffa7;
    margin-bottom: 1rem;
    text-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
}

.hero-description {
    font-size: 1.25rem;
    font-weight: 300;
    color: #a9e7d7ff;
    max-width: 600px;
    margin: 0 auto;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hero-video {
        height: 70vh;
    }
    .hero-title {
        font-size: 3rem;
    }
    .hero-description {
        font-size: 1rem;
    }
}

        .categories {
            padding: 20px 0; /* Reduced padding from 40px */
            text-align: center;
        }
        
        .filter-section {
            margin-bottom: 30px;
        }

        .category-title {
            font-family: "Playfair Display", serif;
            color: rgb(239, 90, 115);
            margin-bottom: 15px;
            font-size: 32px;
        }

        .category-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 40px;
        }

        .category-btn {
            background-color: pink;
            color: rgb(255, 255, 255);
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .category-btn.active,
        .category-btn:hover {
            background-color: pink;
            color: rgb(12, 12, 12);
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .flower-grid {
            padding: 40px 0;
        }

        .section-title {
            font-family: "Playfair Display", serif;
            color: rgb(239, 99, 122);
            text-align: center;
            margin-bottom: 40px;
            font-size: 32px;
        }

        .flower-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .flower-card {
            position: relative;
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .flower-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .color-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border-radius: 15px;
            pointer-events: none;
            transition: background-color 0.3s ease;
            z-index: 1;
            background-color: transparent;
        }

        .flower-card:hover .color-overlay {
            opacity: 0.6;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .flower-image {
            height: 250px;
            overflow: hidden;
            position: relative;
            border-radius: 15px 15px 0 0;
            z-index: 2;
        }

        .flower-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
            display: block;
        }

        .flower-card:hover .flower-image img {
            transform: scale(1.05);
        }

        .flower-info {
            padding: 20px;
            position: relative;
            z-index: 3;
            border-radius: 0 0 15px 15px;
            background: white;
        }

        .flower-name {
            font-family: "Playfair Display", serif;
            color: rgb(235, 74, 100);
            margin-bottom: 10px;
            font-size: 22px;
        }

        .flower-description {
            color: #666;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .flower-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .flower-price {
            color: rgb(17, 16, 16);
            font-weight: bold;
            font-size: 18px;
        }
        
        .flower-actions {
            display: flex;
            gap: 10px;
        }

        .btn-secondary {
            background-color: #ff69b4;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
        }
        
        .add-to-cart-btn, .wishlist-btn {
            background-color: transparent;
            border: 1px solid #ccc;
            color: #555;
            padding: 8px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .add-to-cart-btn:hover {
            background-color: #ff9a9e;
            color: white;
            border-color: #ff9a9e;
        }

        .wishlist-btn:hover {
            background-color: #ff69b4;
            color: white;
            border-color: #ff69b4;
        }

        .btn-secondary:hover {
            background-color: #f971a8;
        }

        @media (min-width: 768px) {
            nav.desktop-nav {
                display: flex !important;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 36px;
            }

            .category-buttons {
                gap: 10px;
            }

            .category-btn {
                padding: 8px 15px;
                font-size: 14px;
            }

            .flower-cards {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }

            .hero {
                padding: 40px 0; /* Reduced padding for mobile */
            }

            .categories {
                padding: 10px 0; /* Reduced padding for mobile */
            }
        }

        @media (max-width: 480px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .hero-title {
                font-size: 28px;
            }

            .flower-cards {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 30px 0; /* Further reduced padding for smaller screens */
            }

            .categories {
                padding: 10px 0; /* Maintained smaller padding */
            }
        }
    </style>
</head>
<body>
    <header class="fixed glass-effect">
        <div class="container">
            <div class="header-left">
                <div class="logo-container">
                    <img
                        src="FLORIST.PNG.jpg"
                        alt="Blooms & Bouquets Logo"
                        class="logo-image"
                        onerror="this.style.display='none'; document.querySelector('.logo-fallback').style.display='flex';"
                    />
                    <div class="logo-fallback">
                        <i class="fas fa-bouquet"></i>
                    </div>
                </div>
                <h1 class="title-font">Blooms & Bouquets</h1>
            </div>

            <nav class="desktop-nav">
                <a href="index.php">Home</a>
                <a href="product.php">Shop</a>
                <a href="collection.php">Collections</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
            </nav>

            <div class="header-icons">
                <form action="product.php" method="GET" class="search-form">
                    <input type="search" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search_query); ?>">
                    <button type="submit" style="display:none;"></button>
                    <i class="fas fa-search search-icon"></i>
                </form>
                <a href="wishlist.php" title="Wishlist" class="wishlist-icon-link">
                    <i class="fas fa-heart"></i>
                    <span id="wishlist-count" class="<?php echo $wishlist_count > 0 ? '' : 'hidden'; ?>"><?php echo $wishlist_count; ?></span>
                </a>
                <!-- The cart icon is now a link to the cart page -->
                <a href="cart.php" title="Cart">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-count" class="<?php echo $cart_count > 0 ? '' : 'hidden'; ?>"><?php echo $cart_count; ?></span>
                </a>
            </div>
        </div>
    </header>

    <section class="hero-video">
    <video autoplay loop muted playsinline class="hero-video-background">
        <source src="vi3.mp4" type="video/mp4" />
        Your browser does not support the video tag.
    </video>
    <div class="hero-content">
        <h1 class="hero-title title-font bloom-animation">
            Our Blooms & Bouquets Shop
        </h1>
        <p class="hero-description">
            Browse our full range of fresh flowers, bouquets, and arrangements. Find the perfect gift for any occasion.
        </p>
    </div>
</section>

<style>
    @keyframes bloom {
        0% { transform: scale(0.95); opacity: 0; }
        200% { transform: scale(1); opacity: 1; }
    }
    .bloom-animation {
        animation: bloom 1.5s ease-in-out forwards;
    }
</style>

    <!-- ===================== Browse by Category ===================== -->
<section class="container mx-auto py-10">
    <h3 class="text-2xl font-bold text-center text-pink-700 mb-6">Browse by Filters</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <!-- Category -->
      <div class="bg-white p-4 rounded-lg shadow">
        <h4 class="font-semibold text-pink-600 mb-2">Category</h4>
        <div class="flex flex-wrap gap-2">
          <a href="<?php echo buildUrl(['category'=>'all']);?>" class="px-3 py-1 rounded-full <?php echo ($filter_category=='all'||$filter_category=='')?'bg-pink-600 text-white':'bg-pink-100 hover:bg-pink-600 hover:text-white';?>">All</a>
          <?php foreach($filter_data['category'] as $cat): ?>
            <a href="<?php echo buildUrl(['category'=>$cat]);?>" class="px-3 py-1 rounded-full <?php echo ($filter_category==$cat)?'bg-pink-600 text-white':'bg-pink-100 hover:bg-pink-600 hover:text-white';?>"><?php echo $cat;?></a>
          <?php endforeach;?>
        </div>
      </div>
      <!-- Season -->
      <div class="bg-white p-4 rounded-lg shadow">
        <h4 class="font-semibold text-pink-600 mb-2">Season</h4>
        <div class="flex flex-wrap gap-2">
          <a href="<?php echo buildUrl(['season'=>'all']);?>" class="px-3 py-1 rounded-full <?php echo ($filter_season=='all'||$filter_season=='')?'bg-pink-600 text-white':'bg-pink-100 hover:bg-pink-600 hover:text-white';?>">All</a>
          <?php foreach($filter_data['season'] as $season): ?>
            <a href="<?php echo buildUrl(['season'=>$season]);?>" class="px-3 py-1 rounded-full <?php echo ($filter_season==$season)?'bg-pink-600 text-white':'bg-pink-100 hover:bg-pink-600 hover:text-white';?>"><?php echo $season;?></a>
          <?php endforeach;?>
        </div>
      </div>
      <!-- Flower Type -->
      <div class="bg-white p-4 rounded-lg shadow">
        <h4 class="font-semibold text-pink-600 mb-2">Flower Type</h4>
        <div class="flex flex-wrap gap-2">
          <a href="<?php echo buildUrl(['flower_type'=>'all']);?>" class="px-3 py-1 rounded-full <?php echo ($filter_flower_type=='all'||$filter_flower_type=='')?'bg-pink-600 text-white':'bg-pink-100 hover:bg-pink-600 hover:text-white';?>">All</a>
          <?php foreach($filter_data['flower_type'] as $type): ?>
            <a href="<?php echo buildUrl(['flower_type'=>$type]);?>" class="px-3 py-1 rounded-full <?php echo ($filter_flower_type==$type)?'bg-pink-600 text-white':'bg-pink-100 hover:bg-pink-600 hover:text-white';?>"><?php echo $type;?></a>
          <?php endforeach;?>
        </div>
      </div>
      <!-- Flower Color -->
      <div class="bg-white p-4 rounded-lg shadow">
        <h4 class="font-semibold text-pink-600 mb-2">Flower Color</h4>
        <div class="flex flex-wrap gap-2">
          <a href="<?php echo buildUrl(['flower_color'=>'all']);?>" class="px-3 py-1 rounded-full <?php echo ($filter_flower_color=='all'||$filter_flower_color=='')?'bg-pink-600 text-white':'bg-pink-100 hover:bg-pink-600 hover:text-white';?>">All</a>
          <?php foreach($filter_data['flower_color'] as $color): ?>
            <a href="<?php echo buildUrl(['flower_color'=>$color]);?>" class="px-3 py-1 rounded-full <?php echo ($filter_flower_color==$color)?'bg-pink-600 text-white':'bg-pink-100 hover:bg-pink-600 hover:text-white';?>"><?php echo $color;?></a>
          <?php endforeach;?>
        </div>
      </div>
    </div>
  </section>



<section class="container mx-auto py-10">
    <h3 class="text-2xl font-bold text-center text-pink-700 mb-6">Shop Items</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <?php
      if ($result && mysqli_num_rows($result) > 0) {
        while ($product = mysqli_fetch_assoc($result)) {
          echo '<div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">';
          echo '<img src="uploads/'.htmlspecialchars($product["image"]).'" alt="'.htmlspecialchars($product["name"]).'" class="w-full h-56 object-cover">';
          echo '<div class="p-4">';
          echo '<h4 class="font-serif text-lg font-bold text-pink-700">'.htmlspecialchars($product["name"]).'</h4>';
          echo '<p class="text-gray-600 text-sm mb-3">'.htmlspecialchars($product["description"]).'</p>';
          echo '<div class="flex justify-between items-center">';
          echo '<span class="font-bold text-gray-800">₹ '.number_format($product["price"], 2).'</span>';
          echo '<div class="flex gap-2">';
          echo '<button class="add-to-cart-btn" data-product-id="'.$product["id"].'"><i class="fas fa-shopping-cart"></i></button>';
          echo '<button class="wishlist-btn" data-product-id="'.$product["id"].'"><i class="fas fa-heart"></i></button>';
          echo '<a href="buy_now.php?product_id='.$product["id"].'" class="bg-pink-600 text-white px-3 py-1 rounded">Buy Now</a>';

          echo '</div>';
          echo '</div>';
          echo '</div>';
          echo '</div>';
        }
      } else {
        echo '<p class="col-span-full text-center text-gray-600">No products found.</p>';
      }
      ?>
    </div>
  </section>

    <div id="status-message" style="position: fixed; bottom: 20px; right: 20px; padding: 10px 20px; background-color: #333; color: white; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); z-index: 100; display: none;"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/color-thief/2.3.2/color-thief.umd.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            try {
                const cards = document.querySelectorAll('.flower-card');
                const colorThief = new ColorThief();
                const statusMessage = document.getElementById('status-message');
                const cartCountSpan = document.getElementById('cart-count');
                const wishlistCountSpan = document.getElementById('wishlist-count');

                function showStatus(message) {
                    statusMessage.textContent = message;
                    statusMessage.style.display = 'block';
                    setTimeout(() => {
                        statusMessage.style.display = 'none';
                    }, 3000);
                }

                function updateCount(element, count) {
                    element.textContent = count;
                    if (count > 0) {
                        element.classList.remove('hidden');
                    } else {
                        element.classList.add('hidden');
                    }
                }

                function setOverlayColor(overlay, img) {
                    try {
                        const dominantColor = colorThief.getColor(img);
                        overlay.style.backgroundColor = `rgb(${dominantColor[0]}, ${dominantColor[1]}, ${dominantColor[2]})`;
                    } catch (e) {
                        console.error("Color Thief error:", e);
                    }
                }

                cards.forEach(card => {
                    const img = card.querySelector('img');
                    const overlay = card.querySelector('.color-overlay');
                    if (!img || !overlay) return;

                    if (img.complete) {
                        setOverlayColor(overlay, img);
                    } else {
                        img.addEventListener('load', () => setOverlayColor(overlay, img));
                    }
                });
                
                // Add event listeners for the new buttons
                const cartButtons = document.querySelectorAll('.add-to-cart-btn');
                const wishlistButtons = document.querySelectorAll('.wishlist-btn');
                const searchIcon = document.querySelector('.search-icon');
                const searchForm = document.querySelector('.search-form');

                searchIcon.addEventListener('click', () => {
                    searchForm.submit();
                });

                cartButtons.forEach(button => {
                    button.addEventListener('click', (event) => {
                        const productId = event.currentTarget.getAttribute('data-product-id');
                        const cartUrl = 'add_to_cart.php';
                        
                        fetch(cartUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ product_id: productId, action: 'add' })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showStatus(data.message);
                                updateCount(cartCountSpan, data.count);
                            } else {
                                showStatus('Error adding to cart: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            showStatus('An error occurred. Please try again.');
                        });
                    });
                });

                wishlistButtons.forEach(button => {
                    button.addEventListener('click', (event) => {
                        const productId = event.currentTarget.getAttribute('data-product-id');
                        const wishlistUrl = 'add_to_wishlist.php';
                        
                        fetch(wishlistUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ product_id: productId })
                        })
                        .then(response => {
                            if (!response.ok) {
                                console.error('Network response was not ok. Status:', response.status, response.statusText);
                                showStatus('Network error occurred. Status: ' + response.status);
                                throw new Error('Network response was not ok.');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                showStatus(data.message);
                                updateCount(wishlistCountSpan, data.count);
                            } else {
                                showStatus('Error adding to wishlist: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            showStatus('An error occurred. Please try again.');
                        });
                    });
                });
            } catch (e) {
                console.error('A critical JavaScript error occurred:', e);
            }
        });
    </script>
</body>
</html>
