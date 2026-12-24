<?php
include '../config/db.php';

// Initialize PDO connection using credentials from db.php
$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];
try {
  $pdo = new PDO($dsn, $user, $password, $options);
} catch (\PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}

// Get hall ID from URL, default to 17 for testing if not set
$hall_id = isset($_GET['id']) ? intval($_GET['id']) : 29;

try {
  // Fetch hall details
  $stmt = $pdo->prepare("SELECT * FROM halls WHERE id = ?");
  $stmt->execute([$hall_id]);
  $hall = $stmt->fetch();

  if (!$hall) {
    die("Hall not found.");
  }

  // Fetch hall images
  $stmt_img = $pdo->prepare("SELECT image_path FROM halls_images WHERE hall_id = ?");
  $stmt_img->execute([$hall_id]);
  $images = $stmt_img->fetchAll(PDO::FETCH_COLUMN);

  // Set default images if none found
  if (empty($images)) {
    $images = [
      'https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
      'https://images.unsplash.com/photo-1465495976277-4387d4b0e4a6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80',
      'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80',
      'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80'
    ];
  } else {
    // Adjust image paths if necessary
    foreach ($images as &$img) {
      $img = '../admin/' . $img;
    }
  }

  // Parse JSON fields if they exist
  $policies = !empty($hall['policies']) ? json_decode($hall['policies'], true) : [];
  $additional_services = !empty($hall['additional_services']) ? json_decode($hall['additional_services'], true) : [];
  $amenities = !empty($hall['amenities']) ? json_decode($hall['amenities'], true) : [];

  // Default policies if not in database
  if (empty($policies)) {
    $policies = [
      "50% advance payment",
      "Book 3 months in advance",
      "Music until 11:00 PM",
      "Alcohol permitted",
      "No smoking indoors"
    ];
  }

  // Default services if not in database
  if (empty($additional_services)) {
    $additional_services = [
      "Professional Photography",
      "Customized Catering",
      "DJ & Live Music",
      "Wedding Decorators",
      "Valet Parking",
      "Bridal Suite"
    ];
  }

} catch (PDOException $e) {
  die("Error fetching data: " . $e->getMessage());
}

// Helper function to format prices
function formatPrice($price)
{
  if (is_numeric($price)) {
    return '₹' . number_format($price, 0);
  }
  return $price;
}
?>
<?php include "../layouts/navbar.php"; ?>
<style>
  :root {
    --primary: #c084fc;
    --primary-dark: #a855f7;
    --secondary: #f59e0b;
    --accent: #f472b6;
    --light: #fdf4ff;
    --dark: #1e293b;
  }

  body {
    font-family: 'Fredoka', sans-serif;
    background: linear-gradient(135deg, #fdf4ff 0%, #fae8ff 100%);
    color: var(--dark);
    min-height: 100vh;
  }

  .venue-container {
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
    box-shadow: 0 10px 25px rgba(192, 132, 252, 0.2);
    position: relative;
    overflow: hidden;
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

  .venue-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
    position: relative;
    display: inline-block;
  }

  .venue-subtitle {
    font-size: 1.2rem;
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
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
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
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  }

  .thumbnail {
    transition: all 0.3s ease;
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
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
    background: white;
    padding: 8px;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease;
    margin: 0 auto;
    text-align: center;
  }

  .feature-card:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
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
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 10px;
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
  }

  .booking-card .card-title {
    color: white;
  }

  .btn-primary {
    background: var(--secondary);
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 15px;
  }

  .btn-primary:hover {
    background: #e59a0b;
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(245, 158, 11, 0.4);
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
    color: rgba(255, 255, 255, 0.8);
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

  .pricing-tiers {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
  }

  .pricing-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border: 2px solid transparent;
  }

  .pricing-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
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
    color: var(--dark);
  }

  .pricing-features {
    list-style: none;
    padding: 0;
    text-align: left;
    margin-bottom: 20px;
  }

  .pricing-features li {
    padding: 8px 0;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pricing-features li:last-child {
    border-bottom: none;
  }

  .pricing-features i {
    color: var(--accent);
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
      background: rgba(255, 255, 255, 0.7);
      border: none;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 1.2rem;
      color: var(--dark);
      transition: all 0.3s ease;
    }

    .carousel-control:hover {
      background: white;
    }

    .pricing-tiers {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="venue-container">
  <!-- Header Section -->
  <div class="header fade-in">
    <h1 class="venue-title"><?php echo htmlspecialchars($hall['hall_name']); ?></h1>
    <p class="venue-subtitle"><?php echo htmlspecialchars($hall['description']); ?></p>
    <div class="stats">
      <div class="stat-item">
        <span
          class="stat-value"><?php echo !empty($hall['weddings_hosted']) ? htmlspecialchars($hall['weddings_hosted']) . '+' : '500+'; ?></span>
        <span class="stat-label">Weddings Hosted</span>
      </div>
      <div class="stat-item">
        <span
          class="stat-value"><?php echo !empty($hall['happy_couples']) ? htmlspecialchars($hall['happy_couples']) . '+' : '5000+'; ?></span>
        <span class="stat-label">Happy Couples</span>
      </div>
      <div class="stat-item">
        <span
          class="stat-value"><?php echo !empty($hall['rating']) ? htmlspecialchars($hall['rating']) . '★' : '4.9★'; ?></span>
        <span class="stat-label">Rating</span>
      </div>
    </div>
    <p class="tagline">
      "<?php echo !empty($hall['spot_description']) ? htmlspecialchars($hall['spot_description']) : 'Creating unforgettable memories for your special day'; ?>"
    </p>
  </div>

  <div class="content-grid">
    <div class="main-content">
      <!-- Image Gallery -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-images"></i> Our Venue</h2>

        <!-- Desktop Gallery -->
        <div class="desktop-gallery">
          <div class="main-image">
            <img id="mainImage" src="<?php echo htmlspecialchars($images[0]); ?>" alt="Main Hall Image">
          </div>
          <div class="thumbnails">
            <?php foreach (array_slice($images, 1, 3) as $img): ?>
              <img class="thumbnail" src="<?php echo htmlspecialchars($img); ?>" onclick="changeMainImage(this)"
                alt="Hall Thumbnail">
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
        <h2 class="card-title"><i class="fas fa-tag"></i> Wedding Packages</h2>
        <div class="pricing-tiers">
          <div class="pricing-card">
            <div class="pricing-name">Basic Package</div>
            <div class="pricing-price">
              <?php echo formatPrice(!empty($hall['basic_price']) ? $hall['basic_price'] : '250000'); ?>
            </div>
            <?php if (!empty($hall['inclusions'])):
              $basic_inclusions = json_decode($hall['inclusions'], true); ?>
              <ul class="pricing-features">
                <?php if (is_array($basic_inclusions)): ?>
                  <?php foreach ($basic_inclusions as $inclusion): ?>
                    <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($inclusion); ?></li>
                  <?php endforeach; ?>
                <?php else: ?>
                  <li><i class="fas fa-check"></i> 6-hour venue booking</li>
                  <li><i class="fas fa-check"></i> Basic decoration</li>
                  <li><i class="fas fa-check"></i> Sound system</li>
                  <li><i class="fas fa-times"></i> Catering service</li>
                  <li><i class="fas fa-times"></i> Photography</li>
                <?php endif; ?>
              </ul>
            <?php else: ?>
              <ul class="pricing-features">
                <li><i class="fas fa-check"></i> 6-hour venue booking</li>
                <li><i class="fas fa-check"></i> Basic decoration</li>
                <li><i class="fas fa-check"></i> Sound system</li>
                <li><i class="fas fa-times"></i> Catering service</li>
                <li><i class="fas fa-times"></i> Photography</li>
              </ul>
            <?php endif; ?>
            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Book Now</button>
          </div>

          <div class="pricing-card popular">
            <div class="popular-badge">Most Popular</div>
            <div class="pricing-name">Premium Package</div>
            <div class="pricing-price">
              <?php echo formatPrice(!empty($hall['standard_price']) ? $hall['standard_price'] : ($hall['price'] ?? '500000')); ?>
            </div>
            <ul class="pricing-features">
              <li><i class="fas fa-check"></i> 8-hour venue booking</li>
              <li><i class="fas fa-check"></i> Premium decoration</li>
              <li><i class="fas fa-check"></i> DJ & sound system</li>
              <li><i class="fas fa-check"></i> Catering for 200 guests</li>
              <li><i class="fas fa-check"></i> Basic photography</li>
            </ul>
            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Book Now</button>
          </div>

          <div class="pricing-card">
            <div class="pricing-name">Luxury Package</div>
            <div class="pricing-price">
              <?php echo formatPrice(!empty($hall['luxury_price']) ? $hall['luxury_price'] : '800000'); ?>
            </div>
            <ul class="pricing-features">
              <li><i class="fas fa-check"></i> 12-hour venue booking</li>
              <li><i class="fas fa-check"></i> Luxury decoration</li>
              <li><i class="fas fa-check"></i> Live music & DJ</li>
              <li><i class="fas fa-check"></i> Catering for 300 guests</li>
              <li><i class="fas fa-check"></i> Professional photography</li>
            </ul>
            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Book Now</button>
          </div>
        </div>
      </div>

      <!-- Premium Amenities -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-star"></i> Premium Amenities</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 mt-2">
          <?php
          // Display amenities from database
          if (!empty($amenities) && is_array($amenities)) {
            $icon_mapping = [
              'AC' => 'fa-snowflake',
              'Parking' => 'fa-parking',
              'Catering' => 'fa-utensils',
              'Furniture' => 'fa-couch',
              'Sound System' => 'fa-music',
              'Lighting' => 'fa-lightbulb',
              'Wi-Fi' => 'fa-wifi',
              'Photo Booth' => 'fa-camera',
              'Generator' => 'fa-bolt',
              'Garden' => 'fa-tree',
              'Stage' => 'fa-th-large',
              'Changing Rooms' => 'fa-restroom'
            ];

            $counter = 0;
            foreach ($amenities as $amenity) {
              if ($counter >= 8)
                break; // Limit to 8 amenities
          
              $icon = 'fa-check-circle'; // Default icon
              foreach ($icon_mapping as $key => $value) {
                if (stripos($amenity, $key) !== false) {
                  $icon = $value;
                  break;
                }
              }

              echo '<div class="feature-card">';
              echo '<div class="feature-icon"><i class="fas ' . $icon . '"></i></div>';
              echo '<div>' . htmlspecialchars($amenity) . '</div>';
              echo '</div>';
              $counter++;
            }

            // Fill remaining slots if needed
            if ($counter < 8) {
              $static_amenities = ['Photo Booth', 'Stage Lighting', 'Free Wi-Fi', 'Generator Backup'];
              for ($i = 0; $i < 8 - $counter && $i < count($static_amenities); $i++) {
                echo '<div class="feature-card">';
                echo '<div class="feature-icon"><i class="fas ';
                if ($static_amenities[$i] == 'Photo Booth')
                  echo 'fa-camera';
                elseif ($static_amenities[$i] == 'Stage Lighting')
                  echo 'fa-lightbulb';
                elseif ($static_amenities[$i] == 'Free Wi-Fi')
                  echo 'fa-wifi';
                elseif ($static_amenities[$i] == 'Generator Backup')
                  echo 'fa-bolt';
                echo '"></i></div>';
                echo '<div>' . $static_amenities[$i] . '</div>';
                echo '</div>';
              }
            }
          } else {
            // Fallback to original features
            $features = [
              ['icon' => 'fa-snowflake', 'text' => !empty($hall['custom_feature1']) ? $hall['custom_feature1'] : 'Central AC'],
              ['icon' => 'fa-parking', 'text' => !empty($hall['custom_feature2']) ? $hall['custom_feature2'] : 'Parking Space'],
              ['icon' => 'fa-utensils', 'text' => 'In-house Catering'],
              ['icon' => 'fa-couch', 'text' => 'Premium Furniture'],
              ['icon' => 'fa-music', 'text' => 'Sound System'],
              ['icon' => 'fa-camera', 'text' => 'Photo Booth'],
              ['icon' => 'fa-lightbulb', 'text' => 'Stage Lighting'],
              ['icon' => 'fa-wifi', 'text' => 'Free Wi-Fi'],
            ];

            foreach ($features as $feature):
              if (!empty($feature['text'])):
                ?>
                <div class="feature-card">
                  <div class="feature-icon"><i class="fas <?php echo $feature['icon']; ?>"></i></div>
                  <div><?php echo htmlspecialchars($feature['text']); ?></div>
                </div>
                <?php
              endif;
            endforeach;
          }
          ?>
        </div>
      </div>
    </div>

    <div class="sidebar">
      <!-- Booking Card -->
      <div class="card booking-card fade-in">
        <h2 class="card-title"><i class="fas fa-calendar-alt"></i> Book Your Date</h2>
        <ul class="info-list">
          <li><i class="fas fa-map-marker-alt"></i> <strong>Location:</strong>
            <?php echo htmlspecialchars($hall['location']); ?></li>
          <li><i class="fas fa-phone"></i> <strong>Contact:</strong>
            <?php echo htmlspecialchars($hall['contact_number']); ?></li>
          <li><i class="fas fa-envelope"></i> <strong>Email:</strong>
            <?php echo htmlspecialchars($hall['email_address']); ?></li>
          <li><i class="fas fa-users"></i> <strong>Max Capacity:</strong>
            <?php echo htmlspecialchars($hall['capacity']); ?> guests</li>
        </ul>


        <!-- <button class="btn-primary"><i class="fas fa-calendar-check"></i> Check Availability</button> -->
      </div>

      <!-- Venue Rules -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-clipboard-list"></i> Venue Policies</h2>
        <ul class="info-list">
          <?php foreach ($policies as $policy): ?>
            <li><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($policy); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Additional Services -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-concierge-bell"></i> Additional Services</h2>
        <ul class="info-list">
          <?php foreach ($additional_services as $service): ?>
            <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($service); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Social Media -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-hashtag"></i> Connect With Us</h2>
        <div style="display: flex; justify-content: space-around; margin-top: 15px;">
          <a href="<?php echo !empty($hall['facebook']) ? htmlspecialchars($hall['facebook']) : '#'; ?>"
            style="color: #3b5998; font-size: 1.5rem;" target="_blank"><i class="fab fa-facebook"></i></a>
          <a href="<?php echo !empty($hall['website']) ? htmlspecialchars($hall['website']) : '#'; ?>"
            style="color: #000000; font-size: 1.5rem;" target="_blank"><i class="fas fa-globe"></i></a>
          <a href="<?php echo !empty($hall['instagram']) ? htmlspecialchars($hall['instagram']) : '#'; ?>"
            style="color: #e1306c; font-size: 1.5rem;" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="tel:<?php echo htmlspecialchars($hall['contact_number']); ?>"
            style="color: #25D366; font-size: 1.5rem;"><i class="fab fa-whatsapp"></i></a>
        </div>
        <p style="text-align: center; margin-top: 15px; font-size: 0.9rem; color: #64748b;">
          Follow us for special offers and wedding inspiration
        </p>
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
</script>
<?php include "../layouts/footer.php"; ?>