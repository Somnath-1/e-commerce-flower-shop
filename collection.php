<?php
// flower_collection.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Blossom Haven - Flower Collection</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <style>
      @import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap");

      /* General Styles */
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
      }

      body {
        background-color: #f9f9f9;
        color: #333;
        line-height: 1.6;
        padding-top: 80px; /* To offset fixed header height */
        
        background-image: url("https://www.transparenttextures.com/patterns/white-subtle-leaves.png");
        background-repeat: repeat;
      }

      .title-font {
        font-family: "Playfair Display", serif;
      }

      .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
      }

      /* Fixed Glass-Effect Header */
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
      }

      header.fixed h1.title-font {
        font-family: "Playfair Display", serif;
        font-weight: 700;
        font-size: 1.5rem;
        color: black;
        margin-left: 0.75rem;
      }

      /* Desktop Navigation */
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
        color: #ff9a9e;
      }

      /* Right Side Icons */
      .header-icons {
        display: flex;
        align-items: center;
        gap: 1rem;
      }

      .header-icons button {
        background: none;
        border: none;
        color: black;
        cursor: pointer;
        font-size: 1.25rem;
        transition: color 0.2s;
        position: relative;
      }

      .header-icons button:hover {
        color: #ff9a9e;
      }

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
      }

      /* Header logo + title container */
      .header-left {
        display: flex;
        align-items: center;
      }

      /* Hero Section */
      .hero {
        position: relative;
        padding: 80px 0;
        text-align: center;
        height: px; /* Set a height to contain the video */
        overflow: hidden; /* Ensures video stays inside the section */
      }

      /* Video background styling */
      #hero-video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -1;
      }

      /* Overlay to make text readable */
      .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 0%;
        background: rgba(240, 125, 125, 0.7); /* Darker overlay for better contrast */
        z-index: 0;
      }

      .hero-content {
        position: relative;
        z-index: 1; /* Make sure content is on top of the overlay */
        padding: 80px 20px;
        color: white; /* Changed color for readability on dark overlay */
      }

      .hero-title {
        font-family: "Playfair Display", serif;
        font-size: 48px;
        color: white; /* Changed color to be readable over the overlay */
        margin-bottom: 20px;
      }

      .hero-description {
        font-size: 18px;
        color: white; /* Changed color to be readable over the overlay */
        max-width: 600px;
        margin: 0 auto 30px;
      }

      /* Flower Grid */
      .flower-grid {
        padding: 40px 0;
      }
      
      .flower-grid-section {
        margin-bottom: 60px; /* Space between partitions */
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

      /* --- Card Styling Improvements --- */
      .flower-card {
        position: relative;
        background-color: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        cursor: pointer;
        display: flex;
        flex-direction: column;
      }

      .flower-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
      }

      .color-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 20px;
        pointer-events: none;
        transition: background-color 0.4s ease, opacity 0.4s ease;
        z-index: 1;
        background-color: transparent;
        opacity: 0;
      }

      .flower-card:hover .color-overlay {
        opacity: 0.5;
      }

      .flower-image {
        height: 250px;
        overflow: hidden;
        position: relative;
        border-radius: 20px 20px 0 0;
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
        transform: scale(1.1);
      }

      .flower-info {
        padding: 25px;
        position: relative;
        z-index: 3;
        border-radius: 0 0 20px 20px;
        background: white;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex-grow: 1;
      }

      .flower-name {
        font-family: "Playfair Display", serif;
        color: rgb(235, 74, 100);
        margin-bottom: 8px;
        font-size: 24px;
      }

      .flower-description {
        color: #666;
        margin-bottom: 20px;
        font-size: 15px;
      }

      .flower-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: auto;
      }

      .btn-secondary {
        background-color: #fce4ec;
        color: rgb(220, 50, 78);
        padding: 10px 20px;
        border: none;
        border-radius: 50px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
      }

      .btn-secondary:hover {
        background-color: #f8bbd0;
        color: white;
      }

      /* Responsive Styles */
      @media (min-width: 768px) {
        nav.desktop-nav {
          display: flex !important;
        }
      }

      @media (max-width: 768px) {
        .hero-title {
          font-size: 36px;
        }

        .flower-cards {
          grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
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

        <!-- <div class="header-icons">
          <button title="Search">
            <i class="fas fa-search"></i>
          </button>

          <button title="Wishlist">
            <i class="fas fa-heart"></i>
            <span></span>
          </button>

          <button title="Cart">
            <i class="fas fa-shopping-cart"></i>
            <span></span>
          </button>
        </div> -->
      </div>
    </header>

    <section class="hero">
      <video autoplay loop muted playsinline id="hero-video">
        <source src="vi1.mp4" type="video/mp4" />
        Your browser does not support the video tag.
      </video>
      <div class="container hero-content">
        <h1 class="hero-title title-font bloom-animation">
          Discover Our Flower Collection
        </h1>
        <p class="hero-description">
          Explore our curated selection of beautiful blooms from around the
          world. Each flower tells a unique story of beauty and resilience.
        </p>
        <a href="flower_collection.php" style="color: #d11242;"> Explore Now</a>
      </div>
    </section>

    <!-- <section class="flower-grid">
      <div class="container">
        <h3 class="section-title title-font">Explore Our New Arrivals</h3>
        <div class="flower-cards">
          <?php
          // Partition 1
          $partition1 = [
              [
                  "name" => "Pink Roses",
                  "description" =>
                      "Symbolizing grace and admiration, these delicate pink roses are perfect for expressing gentle emotions.",
                  "image" =>
                      "https://images.unsplash.com/photo-1563241527-3004b7be0ffd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
                  "alt" =>
                      "Elegant pink roses with delicate petals and fresh dewdrops in morning light",
                  "wiki_link" => "https://en.wikipedia.org/wiki/Rose"
              ],
              [
                  "name" => "Sunflowers",
                  "description" =>
                      "Bright and cheerful sunflowers that bring warmth and happiness to any space with their sunny disposition.",
                  "image" =>
                      "https://images.unsplash.com/photo-1597848212624-e9d2c15731e0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
                  "alt" =>
                      "Vibrant sunflowers with large yellow petals and dark centers facing sunlight",
                  "wiki_link" => "https://en.wikipedia.org/wiki/Helianthus"
              ],
              [
                  "name" => "White Lilies",
                  "description" =>
                      "Elegant and fragrant white lilies that symbolize purity and renewal, perfect for special occasions.",
                  "image" =>
                      "https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
                  "alt" =>
                      "Pure white lilies with elegant long petals and prominent orange stamens",
                  "wiki_link" => "https://en.wikipedia.org/wiki/Lilium"
              ]
          ];
          
          foreach ($partition1 as $flower) {
              echo '<div class="flower-card glass-effect">';
              echo '<div class="color-overlay"></div>';
              echo '<div class="flower-image">';
              echo '<img src="' . htmlspecialchars($flower["image"]) . '" alt="' . htmlspecialchars($flower["alt"]) . '" crossorigin="anonymous" />';
              echo '</div>';
              echo '<div class="flower-info">';
              echo '<h4 class="flower-name title-font">' . htmlspecialchars($flower["name"]) . '</h4>';
              echo '<p class="flower-description">' . htmlspecialchars($flower["description"]) . '</p>';
              echo '<div class="flower-footer">';
              echo '<a href="' . htmlspecialchars($flower["wiki_link"]) . '" target="_blank" class="btn-secondary">View Details</a>';
              echo '</div>';
              echo '</div>';
              echo '</div>';
          }
          ?>
        </div>
      </div>
      
      <div class="container flower-grid-section">
        <h3 class="section-title title-font">Explore Our Classic Bouquets</h3>
        <div class="flower-cards">
          <?php
          // Partition 2
          $partition2 = [
              [
                  "name" => "Purple Orchids",
                  "description" =>
                      "Exotic purple orchids representing luxury and strength, with stunning intricate patterns and long-lasting blooms.",
                  "image" =>
                      "https://images.unsplash.com/photo-1570481662006-a3a1374699e8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
                  "alt" =>
                      "Vibrant purple orchids with intricate patterns growing on mossy bark",
                  "wiki_link" => "https://en.wikipedia.org/wiki/Orchidaceae"
              ],
              [
                  "name" => "Lavender",
                  "description" =>
                      "Fragrant lavender known for its calming properties and beautiful purple spikes, perfect for aromatherapy.",
                  "image" =>
                      "https://images.unsplash.com/photo-1518895949257-7621bdb0256a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
                  "alt" =>
                      "Delicate lavender fields with purple blooms and green foliage under soft sunlight",
                  "wiki_link" => "https://en.wikipedia.org/wiki/Lavandula"
              ],
              [
                  "name" => "Red Tulips",
                  "description" =>
                      "Classic red tulips symbolizing perfect love, with elegant cup-shaped blooms and vibrant crimson color.",
                  "image" =>
                      "https://images.unsplash.com/photo-1520763185298-1b434c919102?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
                  "alt" =>
                      "Bright red tulips with smooth petals arranged in a symmetrical pattern",
                  "wiki_link" => "https://en.wikipedia.org/wiki/Tulip"
              ],
          ];
          
          foreach ($partition2 as $flower) {
              echo '<div class="flower-card glass-effect">';
              echo '<div class="color-overlay"></div>';
              echo '<div class="flower-image">';
              echo '<img src="' . htmlspecialchars($flower["image"]) . '" alt="' . htmlspecialchars($flower["alt"]) . '" crossorigin="anonymous" />';
              echo '</div>';
              echo '<div class="flower-info">';
              echo '<h4 class="flower-name title-font">' . htmlspecialchars($flower["name"]) . '</h4>';
              echo '<p class="flower-description">' . htmlspecialchars($flower["description"]) . '</p>';
              echo '<div class="flower-footer">';
              echo '<a href="' . htmlspecialchars($flower["wiki_link"]) . '" target="_blank" class="btn-secondary">View Details</a>';
              echo '</div>';
              echo '</div>';
              echo '</div>';
          }
          ?>
        </div>
      </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/color-thief/2.3.2/color-thief.umd.js"></script>

    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const cards = document.querySelectorAll('.flower-card');
        const colorThief = new ColorThief();

        cards.forEach(card => {
          const img = card.querySelector('img');
          const overlay = card.querySelector('.color-overlay');

          if (!img || !overlay) return;

          const applyColor = () => {
            try {
              const dominantColor = colorThief.getColor(img);
              const rgb = dominantColor.join(', ');
              overlay.style.backgroundColor = `rgba(${rgb}, 0.8)`;
            } catch (e) {
              console.error("Could not get color from image:", e);
              overlay.style.backgroundColor = 'rgba(255, 182, 193, 0.8)';
            }
          };

          if (img.complete) {
            applyColor();
          } else {
            img.addEventListener('load', applyColor);
            img.addEventListener('error', () => {
              console.error("Image failed to load:", img.src);
              overlay.style.backgroundColor = 'rgba(255, 182, 193, 0.8)';
            });
          }
        });
      });
    </script> -->
  </body>
</html>