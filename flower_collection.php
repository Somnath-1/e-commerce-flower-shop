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
        padding-top: 80px;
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

      @media (min-width: 768px) {
        nav.desktop-nav {
          display: flex !important;
        }
      }

      @media (max-width: 768px) {
        .flower-cards {
          grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
      }

      @media (max-width: 480px) {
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
          <img src="FLORIST.PNG.jpg" alt="Blooms & Bouquets Logo" class="logo-image" 
            onerror="this.style.display='none'; document.querySelector('.logo-fallback').style.display='flex';" />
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
    </div>
  </header>

  <section class="flower-grid">
    <div class="container">
      <h3 class="section-title title-font">Explore Our Flower Collection</h3>
      <div class="flower-cards">
        <?php
        $flowers = [
            [
                "name" => "Red Roses",
                "description" => "Symbolizing grace and admiration, these delicate red roses are perfect for expressing gentle emotions.",
                "image" => "assets/images/red_roses.jpeg",
                "alt" => "Elegant red roses with delicate petals and fresh dewdrops in morning light",
                "wiki_link" => "https://en.wikipedia.org/wiki/Rose"
            ],
            [
                "name" => "Sunflowers",
                "description" => "Bright and cheerful sunflowers that bring warmth and happiness to any space with their sunny disposition.",
                "image" => "assets/images/sunflow.jpg",
                "alt" => "Vibrant sunflowers with large yellow petals and dark centers facing sunlight",
                "wiki_link" => "https://en.wikipedia.org/wiki/Helianthus"
            ],
            [
                "name" => "Mixed Basket",
                "description" => "Elegant and fragrant mixed basket that symbolize purity and renewal, perfect for special occasions.",
                "image" => "assets/images/mixed_basket.jpeg",
                "alt" => "Pure mixed basket with elegant long petals and prominent orange stamens",
                "wiki_link" => "https://en.wikipedia.org/wiki/Lilium"
            ],
            [
                "name" => "Purple Orchids",
                "description" => "Exotic purple orchids representing luxury and strength, with stunning intricate patterns and long-lasting blooms.",
                "image" => "assets/images/orchids.jpeg",
                "alt" => "Vibrant purple orchids with intricate patterns growing on mossy bark",
                "wiki_link" => "https://en.wikipedia.org/wiki/Orchidaceae"
            ],
            [
                "name" => "Rajanigandha",
                "description" => "Fragrant rajanigandha known for its calming properties and beautiful purple spikes, perfect for aromatherapy.",
                "image" => "assets/images/rajanigandha.jpg",
                "alt" => "Delicate rajanigandha fields with purple blooms and green foliage under soft sunlight",
                "wiki_link" => "https://en.wikipedia.org/wiki/Lavandula"
            ],
            [
                "name" => "Lotus",
                "description" => "Classic lotus symbolizing perfect love, with elegant cup-shaped blooms and vibrant crimson color.",
                "image" => "assets/images/lotus.jpg",
                "alt" => "Bright lotus with smooth petals arranged in a symmetrical pattern",
                "wiki_link" => "https://en.wikipedia.org/wiki/Tulip"
            ],
        ];

        foreach ($flowers as $flower) {
            echo '<div class="flower-card glass-effect">';
            echo '<div class="color-overlay"></div>';
            echo '<div class="flower-image">';
            echo '<img src="' . htmlspecialchars($flower["image"]) . '" alt="' . htmlspecialchars($flower["alt"]) . '" crossorigin="anonymous" />';
            echo '</div>';
            echo '<div class="flower-info">';
            echo '<h4 class="flower-name title-font">' . htmlspecialchars($flower["name"]) . '</h4>';
            echo '<p class="flower-description">' . htmlspecialchars($flower["description"]) . '</p>';
            echo '<div class="flower-footer">';
            echo '<a href="' . htmlspecialchars($flower["wiki_link"]) . '" target="_blank" class="btn-secondary">More Details</a>';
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
            overlay.style.backgroundColor = 'rgba(255, 182, 193, 0.8)';
          }
        };

        if (img.complete) {
          applyColor();
        } else {
          img.addEventListener('load', applyColor);
          img.addEventListener('error', () => {
            overlay.style.backgroundColor = 'rgba(255, 182, 193, 0.8)';
          });
        }
      });
    });
  </script>
</body>
</html>
