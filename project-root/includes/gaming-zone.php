<?php
include '../config/db.php';
session_start();

// Get gaming zone ID from URL, default to 32 for testing if not set
$zone_id = isset($_GET['id']) ? intval($_GET['id']) : 32;

// Fetch gaming zone details
$query = "SELECT * FROM gaming_zones WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $zone_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$zone = mysqli_fetch_assoc($result);

if (!$zone) {
    die("Gaming zone not found.");
}

// Fetch gaming zone images
$query_img = "SELECT image_path FROM gaming_zone_images WHERE gaming_zone_id = ?";
$stmt_img = mysqli_prepare($conn, $query_img);
mysqli_stmt_bind_param($stmt_img, "i", $zone_id);
mysqli_stmt_execute($stmt_img);
$result_img = mysqli_stmt_get_result($stmt_img);

$images = [];
while ($row = mysqli_fetch_assoc($result_img)) {
    $images[] = $row['image_path'];
}

// Set default images if none found
if (empty($images)) {
    $images = [
        'https://images.unsplash.com/photo-1542751371-adc38448a05e',
        'https://images.unsplash.com/photo-1511512578047-dfb367046420',
        'https://images.unsplash.com/photo-1534423861386-85a16f5d13fd',
        'https://images.unsplash.com/photo-1542751110-97427bbecf20'
    ];
} else {
    foreach ($images as &$img) {
        if (!filter_var($img, FILTER_VALIDATE_URL)) {
            $img = '../admin/' . $img;
        }
    }
}

// Parse amenities
$amenities_list = !empty($zone['amenities']) ? explode(',', $zone['amenities']) : [];

// Parse popular games
$popular_games = !empty($zone['popular_games']) ? explode(',', $zone['popular_games']) : [];

// Parse safety measures
$safety_measures = !empty($zone['safety_measures']) ? explode(',', $zone['safety_measures']) : [];

// Determine available game types
$game_types = [];
if ($zone['game_pc'] == 1) $game_types[] = 'PC Games';
if ($zone['game_console'] == 1) $game_types[] = 'Console Games';
if ($zone['game_vr'] == 1) $game_types[] = 'VR Games';
if ($zone['game_arcade'] == 1) $game_types[] = 'Arcade Games';
if ($zone['game_board'] == 1) $game_types[] = 'Board Games';

?>


<?php include "../layouts/navbar.php"; ?>
<style>
  :root {
    --primary: #6366f1;
    --primary-dark: #4f46e5;
    --secondary: #f59e0b;
    --accent: #ec4899;
    --neon: #00c853;
    --light-bg: #f8fafc;
    --card-bg: #ffffff;
    --text-dark: #1e293b;
    --text-light: #64748b;
    --border: #e2e8f0;
  }

  body {
    font-family: 'Fredoka', sans-serif;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    color: var(--text-dark);
    min-height: 100vh;
  }

  .gaming-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
  }

  .header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.2);
  }

  .header::before {
    content: "";
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.1);
    transform: rotate(30deg);
  }

  .gaming-title {
    font-size: 2.8rem;
    font-weight: 700;
    margin-bottom: 10px;
    position: relative;
    display: inline-block;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  .gaming-subtitle {
    font-size: 1.3rem;
    opacity: 0.9;
    margin-bottom: 20px;
  }

  .tagline {
    font-style: italic;
    font-size: 1.1rem;
    margin-top: 15px;
    opacity: 0.9;
  }

  .content-grid {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 30px;
  }

  .main-content {
    display: flex;
    flex-direction: column;
    gap: 30px;
  }

  .sidebar {
    display: flex;
    flex-direction: column;
    gap: 30px;
  }

  .card {
    background: var(--card-bg);
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid var(--border);
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(99, 102, 241, 0.15);
    border-color: var(--primary);
  }

  .card-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: var(--primary);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .card-title i {
    color: var(--secondary);
  }

  .fade-in {
    animation: fadeIn 1s ease-in;
  }

  @keyframes fadeIn {
    0% {
      opacity: 0;
      transform: translateY(20px);
    }

    100% {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .thumbnail:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 200, 83, 0.2);
  }

  .thumbnail {
    transition: all 0.3s ease;
    border: 2px solid transparent;
  }

  .thumbnail:hover {
    border-color: var(--neon);
  }

  .desktop-gallery {
    display: flex;
    gap: 16px;
    margin-bottom: 20px;
  }

  .main-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    border: 1px solid var(--border);
  }

  .thumbnails {
    flex: 30%;
    display: flex;
    flex-direction: column;
    gap: 12px;
    height: 400px;
    max-width: 240px;
  }

  .thumbnail {
    width: 100%;
    height: calc((100% - 24px) / 3);
    object-fit: cover;
    border-radius: 8px;
    cursor: pointer;
  }

  .feature-card {
    width: 130px;
    height: 130px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: var(--card-bg);
    padding: 8px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    transition: transform 0.2s ease;
    margin: 0 auto;
    text-align: center;
    border: 1px solid var(--border);
  }

  .feature-card:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(0, 200, 83, 0.15);
    border-color: var(--neon);
  }

  .feature-icon {
    font-size: 2rem;
    margin-bottom: 10px;
    color: var(--primary);
  }

  .carousel {
    display: none;
  }

  .info-list {
    list-style: none;
    padding: 0;
  }

  .info-list li {
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text-dark);
  }

  .info-list li:last-child {
    border-bottom: none;
  }

  .info-list i {
    color: var(--primary);
    width: 20px;
  }

  .booking-card {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.2);
  }

  .booking-card .card-title {
    color: white;
  }

  .booking-card .info-list li {
    color: white;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--secondary) 0%, #e59a0b 100%);
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 15px;
  }

  .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.5);
  }

  .stats {
    display: flex;
    justify-content: space-around;
    text-align: center;
    margin-top: 20px;
  }

  .stat-item {
    display: flex;
    flex-direction: column;
  }

  .stat-value {
    font-size: 2rem;
    font-weight: 700;
    color: white;
  }

  .stat-label {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.9);
  }

  .badge {
    display: inline-block;
    background: var(--accent);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-left: 10px;
  }

  .gaming-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
  }

  .gaming-card {
    background: var(--card-bg);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid var(--border);
  }

  .gaming-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(99, 102, 241, 0.15);
    border-color: var(--primary);
  }

  .gaming-image {
    height: 160px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
  }

  .gaming-content {
    padding: 20px;
  }

  .game-title {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--text-dark);
  }

  .gaming-features {
    list-style: none;
    padding: 0;
    margin-bottom: 15px;
  }

  .gaming-features li {
    padding: 5px 0;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    color: var(--text-light);
  }

  .gaming-features i {
    color: var(--primary);
  }

  .gaming-capacity {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
  }

  .capacity-badge {
    background: var(--primary);
    color: white;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
  }

  .pricing-tiers {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
  }

  .pricing-card {
    background: var(--card-bg);
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 2px solid transparent;
  }

  .pricing-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(99, 102, 241, 0.15);
  }

  .pricing-card.popular {
    border-color: var(--secondary);
    position: relative;
  }

  .popular-badge {
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--secondary);
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
  }

  .pricing-name {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--primary);
  }

  .pricing-price {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    color: var(--text-dark);
  }

  .pricing-features {
    list-style: none;
    padding: 0;
    text-align: left;
    margin-bottom: 20px;
  }

  .pricing-features li {
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-light);
  }

  .pricing-features li:last-child {
    border-bottom: none;
  }

  .pricing-features i {
    color: var(--primary);
  }

  @media (max-width: 1024px) {
    .content-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 768px) {
    .desktop-gallery {
      display: none;
    }

    .carousel {
      display: block;
      position: relative;
      width: 100%;
      overflow: hidden;
      margin-bottom: 20px;
    }

    .carousel-inner {
      display: flex;
      transition: transform 0.5s ease;
    }

    .carousel-item {
      min-width: 100%;
    }

    .carousel-item img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 12px;
    }

    .carousel-controls {
      position: absolute;
      top: 50%;
      width: 100%;
      display: flex;
      justify-content: space-between;
      transform: translateY(-50%);
      padding: 0 15px;
    }

    .carousel-control {
      background: rgba(255, 255, 255, 0.9);
      border: none;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 1.2rem;
      color: var(--text-dark);
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .carousel-control:hover {
      background: white;
      transform: scale(1.1);
    }

    .gaming-grid {
      grid-template-columns: 1fr;
    }

    .pricing-tiers {
      grid-template-columns: 1fr;
    }
  }
</style>
<div class="gaming-container">
  <!-- Header Section -->
  <div class="header fade-in">
    <h1 class="gaming-title"><?php echo htmlspecialchars($zone['zone_name']); ?></h1>
    <p class="gaming-subtitle"><?php echo htmlspecialchars($zone['spot_description']); ?></p>
    <div class="stats">
      <div class="stat-item">
        <span class="stat-value"><?php echo htmlspecialchars($zone['station_count'] ?: '50+'); ?></span>
        <span class="stat-label">Gaming Stations</span>
      </div>
      <div class="stat-item">
        <span class="stat-value"><?php echo htmlspecialchars($zone['total_games'] ?: '1000+'); ?></span>
        <span class="stat-label">Games Available</span>
      </div>
      <div class="stat-item">
        <span
          class="stat-value"><?php echo htmlspecialchars($zone['rating'] ? $zone['rating'] . '★' : '4.8★'); ?></span>
        <span class="stat-label">Gamer Rating</span>
      </div>
    </div>
    <p class="tagline">
      <?php echo htmlspecialchars(!empty($zone['tagline']) ? '"' . $zone['tagline'] . '"' : '"Where virtual worlds come to life"'); ?>
    </p>
  </div>

  <div class="content-grid">
    <div class="main-content">
      <!-- Image Gallery -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-gamepad"></i> Gaming Zone</h2>

        <!-- Desktop Gallery -->
        <div class="desktop-gallery">
          <div class="main-image">
            <img id="mainImage" src="<?php echo htmlspecialchars($images[0]); ?>" alt="Main Gaming Zone Image">
          </div>
          <div class="thumbnails">
            <?php foreach (array_slice($images, 1, 3) as $img): ?>
              <img class="thumbnail" src="<?php echo htmlspecialchars($img); ?>" onclick="changeMainImage(this)"
                alt="Gaming Thumbnail">
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Mobile Carousel -->
        <div class="carousel">
          <div class="carousel-inner" id="carouselInner">
            <?php foreach ($images as $img): ?>
              <div class="carousel-item"><img src="<?php echo htmlspecialchars($img); ?>" alt="Image"></div>
            <?php endforeach; ?>
          </div>
          <div class="carousel-controls">
            <button class="carousel-control" onclick="moveSlide(-1)">❮</button>
            <button class="carousel-control" onclick="moveSlide(1)">❯</button>
          </div>
        </div>
      </div>

      <!-- Pricing Plans -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-tag"></i> Gaming Packages</h2>
        <div class="pricing-tiers">
          <div
            class="pricing-card <?php echo ($zone['price_per_hour'] && !$zone['day_pass_price'] && !$zone['monthly_price']) ? 'popular' : ''; ?>">
            <?php if (($zone['price_per_hour'] && !$zone['day_pass_price'] && !$zone['monthly_price'])): ?>
              <div class="popular-badge">Most Popular</div>
            <?php endif; ?>
            <div class="pricing-name">Hourly Pass</div>
            <div class="pricing-price">
              ₹<?php echo !empty($zone['price_per_hour']) ? htmlspecialchars($zone['price_per_hour']) : '200'; ?>/hour
            </div>
            <ul class="pricing-features">
              <li><i class="fas fa-check"></i> PC/Console access</li>
              <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($zone['total_games'] ?: '1000+'); ?> games
                library</li>
              <li><i class="<?php echo ($zone['game_vr'] == 1) ? 'fas fa-check' : 'fas fa-times'; ?>"></i> VR
                experience</li>
              <li><i class="fas fa-times"></i> Tournament entry</li>
            </ul>
            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Book Now</button>
          </div>

          <div
            class="pricing-card <?php echo ($zone['day_pass_price'] && !$zone['monthly_price']) ? 'popular' : ''; ?>">
            <?php if (($zone['day_pass_price'] && !$zone['monthly_price'])): ?>
              <div class="popular-badge">Most Popular</div>
            <?php endif; ?>
            <div class="pricing-name">Day Pass</div>
            <div class="pricing-price">
              ₹<?php echo !empty($zone['day_pass_price']) ? htmlspecialchars($zone['day_pass_price']) : '800'; ?>/day
            </div>
            <ul class="pricing-features">
              <li><i class="fas fa-check"></i> Unlimited gaming</li>
              <li><i class="fas fa-check"></i> VR experience included</li>
              <li><i
                  class="<?php echo ($zone['food_beverages_available'] == 1) ? 'fas fa-check' : 'fas fa-times'; ?>"></i>
                Free snacks & drinks</li>
              <li><i class="fas fa-check"></i> Tournament entry</li>
            </ul>
            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Book Now</button>
          </div>

          <div class="pricing-card <?php echo ($zone['monthly_price']) ? 'popular' : ''; ?>">
            <?php if ($zone['monthly_price']): ?>
              <div class="popular-badge">Most Popular</div>
            <?php endif; ?>
            <div class="pricing-name">Monthly Membership</div>
            <div class="pricing-price">
              ₹<?php echo !empty($zone['monthly_price']) ? htmlspecialchars($zone['monthly_price']) : '5,000'; ?>/month
            </div>
            <ul class="pricing-features">
              <li><i class="fas fa-check"></i> Unlimited access</li>
              <li><i class="fas fa-check"></i> Priority booking</li>
              <li><i class="fas fa-check"></i> Free tournament entries</li>
              <li><i class="fas fa-check"></i> Member-only events</li>
            </ul>
            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Book Now</button>
          </div>
        </div>
      </div>

      <!-- Gaming Facilities -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-star"></i> Gaming Facilities</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 mt-2">
          <?php
          // Dynamic amenities from database
          $amenity_icons = [
            'PC Gaming' => 'fa-desktop',
            'Console Gaming' => 'fa-gamepad',
            'VR Games' => 'fa-vr-cardboard',
            'Arcade Games' => 'fa-gamepad',
            'Board Games' => 'fa-chess',
            'WiFi' => 'fa-wifi',
            'Food & Beverages' => 'fa-utensils',
            'AC' => 'fa-snowflake',
            'Tournaments' => 'fa-trophy',
            'Comfort Seating' => 'fa-couch',
            'Snack Bar' => 'fa-utensils',
            'LAN Parties' => 'fa-network-wired',
          ];

          $displayed_amenities = 0;
          foreach ($amenities_list as $amenity):
            $amenity = trim($amenity);
            if (!empty($amenity) && $displayed_amenities < 8):
              $icon = $amenity_icons[$amenity] ?? 'fa-check';
              ?>
              <div class="feature-card">
                <div class="feature-icon"><i class="fas <?php echo $icon; ?>"></i></div>
                <div><?php echo htmlspecialchars($amenity); ?></div>
              </div>
              <?php
              $displayed_amenities++;
            endif;
          endforeach;

          // Fill remaining slots with default amenities
          $default_amenities = [
            ['icon' => 'fa-desktop', 'text' => 'PC Gaming'],
            ['icon' => 'fa-gamepad', 'text' => 'Console Games'],
            ['icon' => 'fa-vr-cardboard', 'text' => 'VR Games'],
            ['icon' => 'fa-trophy', 'text' => 'Tournaments'],
            ['icon' => 'fa-wifi', 'text' => 'High Speed WiFi'],
            ['icon' => 'fa-utensils', 'text' => 'Snack Bar'],
            ['icon' => 'fa-couch', 'text' => 'Comfort Seating'],
            ['icon' => 'fa-snowflake', 'text' => 'AC Environment'],
          ];

          for ($i = $displayed_amenities; $i < 8; $i++):
            $amenity = $default_amenities[$i] ?? $default_amenities[0];
            ?>
            <div class="feature-card">
              <div class="feature-icon"><i class="fas <?php echo $amenity['icon']; ?>"></i></div>
              <div><?php echo $amenity['text']; ?></div>
            </div>
          <?php endfor; ?>
        </div>
      </div>

      <!-- Available Games -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-dice"></i> Popular Games</h2>
        <div class="gaming-grid">
          <?php
          // Game type cards based on database
          $game_categories = [];

          if ($zone['game_pc'] == 1) {
            $game_categories[] = [
              'title' => 'PC Games',
              'icon' => 'fa-desktop',
              'features' => array_slice($popular_games, 0, 4),
              'description' => 'High-end gaming PCs',
              'stations' => floor($zone['station_count'] * 0.5) ?: '25'
            ];
          }

          if ($zone['game_console'] == 1) {
            $game_categories[] = [
              'title' => 'Console Games',
              'icon' => 'fa-gamepad',
              'features' => array_slice($popular_games, 0, 4),
              'description' => 'PS5 & Xbox Series X',
              'stations' => floor($zone['station_count'] * 0.3) ?: '15'
            ];
          }

          if ($zone['game_vr'] == 1) {
            $game_categories[] = [
              'title' => 'VR Games',
              'icon' => 'fa-vr-cardboard',
              'features' => array_slice($popular_games, 0, 4),
              'description' => 'Immersive VR experience',
              'stations' => floor($zone['station_count'] * 0.2) ?: '8'
            ];
          }

          // If no game types are enabled, show default categories
          if (empty($game_categories)) {
            $game_categories = [
              [
                'title' => 'FPS Games',
                'icon' => 'fa-crosshairs',
                'features' => ['Call of Duty', 'Counter-Strike 2', 'Valorant', 'Apex Legends'],
                'description' => 'Competitive gaming',
                'stations' => '25'
              ],
              [
                'title' => 'Racing Games',
                'icon' => 'fa-car',
                'features' => ['Forza Horizon 5', 'Need for Speed', 'Gran Turismo', 'F1 2023'],
                'description' => 'Racing simulators',
                'stations' => '8'
              ],
              [
                'title' => 'RPG & Adventure',
                'icon' => 'fa-dragon',
                'features' => ['Elden Ring', 'Cyberpunk 2077', 'The Witcher 3', 'God of War'],
                'description' => 'Immersive stories',
                'stations' => '15'
              ]
            ];
          }

          foreach ($game_categories as $category):
            ?>
            <div class="gaming-card">
              <div class="gaming-image">
                <i class="fas <?php echo $category['icon']; ?>"></i>
              </div>
              <div class="gaming-content">
                <div class="game-title"><?php echo $category['title']; ?></div>
                <ul class="gaming-features">
                  <?php foreach ($category['features'] as $game): ?>
                    <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($game); ?></li>
                  <?php endforeach; ?>
                </ul>
                <div class="gaming-capacity">
                  <span><?php echo $category['description']; ?></span>
                  <span class="capacity-badge"><?php echo $category['stations']; ?> Stations</span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="sidebar">
      <!-- Booking Card -->
      <div class="card booking-card fade-in">
        <h2 class="card-title"><i class="fas fa-calendar-alt"></i> Book Your Session</h2>
        <ul class="info-list">
          <li><i class="fas fa-map-marker-alt"></i> <strong>Location:</strong>
            <?php echo htmlspecialchars($zone['location']); ?></li>
          <li><i class="fas fa-phone"></i> <strong>Contact:</strong>
            <?php echo htmlspecialchars($zone['contact_number']); ?></li>
          <li><i class="fas fa-clock"></i> <strong>Operating Hours:</strong>
            <?php echo !empty($zone['operating_hours']) ? htmlspecialchars($zone['operating_hours']) : '10:00 AM to 2:00 AM'; ?>
          </li>
          <li><i class="fas fa-users"></i> <strong>Capacity:</strong>
            <?php echo htmlspecialchars($zone['station_count'] ?: '50'); ?>+ gamers</li>
        </ul>
        <!-- <button class="btn-primary"><i class="fas fa-gamepad"></i> Book Now</button> -->

        <!-- Book Now Button -->
        <?php if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
          <button
            onclick="openBookingModal('<?= $zone['id'] ?>', 'gaming_zones', '<?= htmlspecialchars($zone['email_address']) ?>')"
            class="mt-4 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition duration-300 ease-in-out transform hover:scale-105">
            📅 Book Now
          </button>

        <?php else: ?>
          <button onclick="window.location.href='../login/signIn.html'"
            class="mt-4 px-6 py-3 bg-gray-600 text-white font-semibold rounded-lg shadow-md hover:bg-gray-700 transition duration-300 ease-in-out transform hover:scale-105">
            🔒 Login to Book
          </button>
        <?php endif; ?>
      </div>

      <!-- Gaming Rules -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-clipboard-list"></i> Gaming Rules</h2>
        <ul class="info-list">
          <?php if (!empty($safety_measures)): ?>
            <?php foreach ($safety_measures as $measure): ?>
              <?php $measure = trim($measure); ?>
              <?php if (!empty($measure)): ?>
                <li><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($measure); ?></li>
              <?php endif; ?>
            <?php endforeach; ?>
          <?php else: ?>
            <li><i class="fas fa-user"></i> Age 13+ only</li>
            <li><i class="fas fa-id-card"></i> ID proof required</li>
            <li><i class="fas fa-clock"></i> Time limits apply</li>
            <li><i class="fas fa-ban"></i> No cheating/hacking</li>
            <li><i class="fas fa-users"></i> Respect other gamers</li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Additional Services -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-concierge-bell"></i> Additional Services</h2>
        <ul class="info-list">
          <li><i class="<?php echo ($zone['food_beverages_available'] == 1) ? 'fas fa-check' : 'fas fa-times'; ?>"></i>
            Food & Beverages</li>
          <li><i class="fas fa-trophy"></i> Weekly Tournaments</li>
          <li><i class="fas fa-users"></i> Gaming Communities</li>
          <li><i class="fas fa-graduation-cap"></i> Coaching Sessions</li>
          <li><i class="fas fa-birthday-cake"></i> Birthday Parties</li>
          <li><i class="fas fa-network-wired"></i> LAN Parties</li>
        </ul>
      </div>

      <!-- Social Media -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-hashtag"></i> Connect With Us</h2>
        <div style="display: flex; justify-content: space-around; margin-top: 15px;">
          <?php if (!empty($zone['facebook_url'])): ?>
            <a href="<?php echo htmlspecialchars($zone['facebook_url']); ?>" target="_blank"
              style="color: #3b5998; font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
          <?php endif; ?>
          <?php if (!empty($zone['twitter_url'])): ?>
            <a href="<?php echo htmlspecialchars($zone['twitter_url']); ?>" target="_blank"
              style="color: #1da1f2; font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
          <?php endif; ?>
          <?php if (!empty($zone['instagram_url'])): ?>
            <a href="<?php echo htmlspecialchars($zone['instagram_url']); ?>" target="_blank"
              style="color: #e1306c; font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
          <?php endif; ?>
          <?php if (!empty($zone['website_url'])): ?>
            <a href="<?php echo htmlspecialchars($zone['website_url']); ?>" target="_blank"
              style="color: #6366f1; font-size: 1.5rem;"><i class="fas fa-globe"></i></a>
          <?php endif; ?>
        </div>
        <p style="text-align: center; margin-top: 15px; font-size: 0.9rem; color: var(--text-light);">
          Follow for tournaments and gaming events
        </p>
      </div>
    </div>
  </div>
</div>


<!-- Booking Modal -->
<div id="bookingModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
  aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
      onclick="closeBookingModal()"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
    <div
      class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
      <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
        <div class="sm:flex sm:items-start">
          <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Book this Spot</h3>
            <div class="mt-2">
              <form action="process_booking.php" method="POST" class="space-y-4">
                <input type="hidden" name="spot_id" id="modal_spot_id">
                <input type="hidden" name="spot_type" id="modal_spot_type">
                <input type="hidden" name="owner_email" id="modal_owner_email">

                <!-- Customer Name is now taken from session -->

                <div>
                  <label class="block text-sm font-medium text-gray-700">Date</label>
                  <input type="date" name="booking_date" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border p-2">
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700">Time Slot</label>
                  <input type="text" name="booking_time" placeholder="e.g., 5:00 PM - 6:00 PM"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border p-2">
                </div>

                <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                  <button type="submit"
                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:col-start-2 sm:text-sm">
                    Submit Request
                  </button>
                  <button type="button" onclick="closeBookingModal()"
                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:col-start-1 sm:text-sm">
                    Cancel
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<script>
  // Image gallery functionality
  function changeMainImage(thumb) {
    document.getElementById('mainImage').src = thumb.src;
  }

  // Carousel functionality for mobile
  let currentSlide = 0;

  function moveSlide(direction) {
    const carouselInner = document.getElementById('carouselInner');
    const slides = document.querySelectorAll('.carousel-item');
    const totalSlides = slides.length;

    currentSlide += direction;

    if (currentSlide < 0) {
      currentSlide = totalSlides - 1;
    } else if (currentSlide >= totalSlides) {
      currentSlide = 0;
    }

    carouselInner.style.transform = `translateX(-${currentSlide * 100}%)`;
  }

  // Auto-advance carousel on mobile
  setInterval(() => {
    if (window.innerWidth <= 768) {
      moveSlide(1);
    }
  }, 5000);

  function openBookingModal(id, type, email) {
    document.getElementById('modal_spot_id').value = id;
    document.getElementById('modal_spot_type').value = type;
    document.getElementById('modal_owner_email').value = email;
    document.getElementById('bookingModal').classList.remove('hidden');
  }

  function closeBookingModal() {
    document.getElementById('bookingModal').classList.add('hidden');
  }
</script>
<?php include "../layouts/footer.php"; ?>