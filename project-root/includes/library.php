<?php

include '../config/db.php';

session_start();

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

// Get library ID from URL, default to 8 for testing if not set
$library_id = isset($_GET['id']) ? intval($_GET['id']) : 22;

try {
  // Fetch library details
  $stmt = $pdo->prepare("SELECT * FROM libraries WHERE id = ?");
  $stmt->execute([$library_id]);
  $library = $stmt->fetch();

  if (!$library) {
    die("Library not found.");
  }

  // Fetch library images
  $stmt_img = $pdo->prepare("SELECT image_path FROM libraries_images WHERE library_id = ?");
  $stmt_img->execute([$library_id]);
  $images = $stmt_img->fetchAll(PDO::FETCH_COLUMN);

  // Set default images if none found
  if (empty($images)) {
    $images = [
      'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
      'https://images.unsplash.com/photo-1568667256549-094345857637?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
      'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ];
  } else {
    // Adjust image paths if necessary
    foreach ($images as &$img) {
      if (!filter_var($img, FILTER_VALIDATE_URL)) {
        $img = '../admin/' . $img;
      }
    }
  }

} catch (PDOException $e) {
  die("Error fetching data: " . $e->getMessage());
}

// Parse amenities from JSON or comma-separated string
$amenities = [];
if (!empty($library['amenities'])) {
  if (strpos($library['amenities'], '[') === 0) {
    // JSON format
    $amenities = json_decode($library['amenities'], true);
  } else {
    // Comma-separated format
    $amenities = array_map('trim', explode(',', $library['amenities']));
  }
}

// Default amenities if none in database
$defaultAmenities = ['Cafeteria', 'Discussion Room', 'Digital Library'];
$allAmenities = array_merge($amenities, $defaultAmenities);

// Parse membership plans if available
$membershipPlans = [];
if (!empty($library['membership_plans'])) {
  if (strpos($library['membership_plans'], '[') === 0) {
    $membershipPlans = json_decode($library['membership_plans'], true);
  }
}

// Define pricing from database or defaults
$weeklyPrice = !empty($library['weekly_price']) ? $library['weekly_price'] : 300;
$monthlyPrice = !empty($library['monthly_price']) ? $library['monthly_price'] : (!empty($library['price_per_hour']) ? $library['price_per_hour'] : 800);
$yearlyPrice = !empty($library['yearly_price']) ? $library['yearly_price'] : 8000;

// Parse custom features
$features = [
  ['icon' => 'fa-wifi', 'text' => !empty($library['facility_wifi']) && $library['facility_wifi'] == 1 ? 'Free Wi-Fi' : ''],
  ['icon' => 'fa-snowflake', 'text' => !empty($library['custom_feature1']) ? $library['custom_feature1'] : ''],
  ['icon' => 'fa-chair', 'text' => !empty($library['custom_feature2']) ? $library['custom_feature2'] : ''],
  ['icon' => 'fa-book', 'text' => !empty($library['facility_ebooks']) && $library['facility_ebooks'] == 1 ? 'E-Books Available' : ''],
  ['icon' => 'fa-plug', 'text' => 'Power Outlets'],
  ['icon' => 'fa-laptop', 'text' => !empty($library['facility_computers']) && $library['facility_computers'] == 1 ? 'Computer Access' : ''],
  ['icon' => 'fa-print', 'text' => !empty($library['facility_photocopier']) && $library['facility_photocopier'] == 1 ? 'Photocopy Service' : ''],
  ['icon' => 'fa-qrcode', 'text' => !empty($library['facility_scanner']) && $library['facility_scanner'] == 1 ? 'Scanner Available' : ''],
];

// Filter out empty features
$features = array_filter($features, function ($feature) {
  return !empty($feature['text']);
});

// Add some default features if we don't have enough
$defaultFeatures = [
  ['icon' => 'fa-coffee', 'text' => 'Cafeteria'],
  ['icon' => 'fa-users', 'text' => 'Discussion Room'],
  ['icon' => 'fa-newspaper', 'text' => 'Newspapers'],
];

// Ensure we have at least 8 features for the grid
while (count($features) < 8) {
  $features[] = array_shift($defaultFeatures);
  if (empty($defaultFeatures))
    break;
}

// Get operating hours - you might want to add this field to your database
$operatingHours = "7:00 AM to 10:00 PM"; // Default, consider adding to database

// Calculate available seats if total_seats is available
$availableSeats = !empty($library['total_seats']) ? $library['total_seats'] - 5 : 15; // Subtract some as occupied

// Additional services based on database fields
$additionalServices = [];
if (!empty($library['facility_photocopier']) && $library['facility_photocopier'] == 1) {
  $additionalServices[] = ['icon' => 'fa-print', 'text' => 'Printing & Xerox'];
}
if (!empty($library['reading_room_available']) && $library['reading_room_available'] == 1) {
  $additionalServices[] = ['icon' => 'fa-book-reader', 'text' => 'Reading Room'];
}
if (!empty($library['facility_computers']) && $library['facility_computers'] == 1) {
  $additionalServices[] = ['icon' => 'fa-laptop', 'text' => 'Computer Station'];
}

// Add default services
$defaultServices = [
  ['icon' => 'fa-coffee', 'text' => 'Coffee Machine'],
  ['icon' => 'fa-newspaper', 'text' => 'Daily Newspapers'],
  ['icon' => 'fa-charging-station', 'text' => 'Charging Points'],
  ['icon' => 'fa-lock', 'text' => 'Locker Facility'],
];

$allServices = array_merge($additionalServices, $defaultServices);

?>
<?php include "../layouts/navbar.php"; ?>
<style>
  /* Your existing CSS remains the same */
  :root {
    --primary: #4f46e5;
    --primary-dark: #4338ca;
    --secondary: #f59e0b;
    --accent: #10b981;
    --light: #f8fafc;
    --dark: #1e293b;
  }

  body {
    font-family: 'Fredoka', sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    color: var(--dark);
    min-height: 100vh;
  }

  .library-container {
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
    box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);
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

  .library-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
    position: relative;
    display: inline-block;
  }

  .library-subtitle {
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

<div class="library-container">
  <!-- Header Section -->
  <div class="header fade-in">
    <h1 class="library-title"><?php echo htmlspecialchars($library['library_name']); ?></h1>
    <p class="library-subtitle"><?php echo htmlspecialchars($library['spot_description']); ?></p>
    <div class="stats">
      <div class="stat-item">
        <span
          class="stat-value"><?php echo !empty($library['total_books']) ? htmlspecialchars($library['total_books']) . '+' : '5000+'; ?></span>
        <span class="stat-label">Books</span>
      </div>
      <div class="stat-item">
        <span
          class="stat-value"><?php echo !empty($library['total_seats']) ? htmlspecialchars($library['total_seats']) . '+' : '100+'; ?></span>
        <span class="stat-label">Seats</span>
      </div>
      <div class="stat-item">
        <span class="stat-value">4.9★</span>
        <span class="stat-label">Rating</span>
      </div>
    </div>
  </div>

  <div class="content-grid">
    <div class="main-content">
      <!-- Image Gallery -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-images"></i> Library Gallery</h2>

        <!-- Desktop Gallery -->
        <div class="desktop-gallery">
          <div class="main-image">
            <img id="mainImage" src="<?php echo htmlspecialchars($images[0]); ?>" alt="Main Library Image">
          </div>
          <div class="thumbnails">
            <?php foreach (array_slice($images, 1, 3) as $img): ?>
              <img class="thumbnail" src="<?php echo htmlspecialchars($img); ?>" onclick="changeMainImage(this)"
                alt="Library Thumbnail">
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
        <h2 class="card-title"><i class="fas fa-tag"></i> Membership Plans</h2>
        <div class="pricing-tiers">
          <div class="pricing-card">
            <div class="pricing-name">Weekly Pass</div>
            <div class="pricing-price">₹<?php echo htmlspecialchars($weeklyPrice); ?></div>
            <ul class="pricing-features">
              <li><i class="fas fa-check"></i> 7 Days Access</li>
              <li><i class="fas fa-check"></i> Standard Seating</li>
              <li><i class="fas fa-check"></i> Free Wi-Fi</li>
              <li><i class="fas fa-times"></i> Locker Access</li>
              <li><i class="fas fa-times"></i> Book Borrowing</li>
            </ul>
            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Join Now</button>
          </div>

          <div class="pricing-card popular">
            <div class="popular-badge">Most Popular</div>
            <div class="pricing-name">Monthly Pass</div>
            <div class="pricing-price">₹<?php echo htmlspecialchars($monthlyPrice); ?></div>
            <ul class="pricing-features">
              <li><i class="fas fa-check"></i> 30 Days Access</li>
              <li><i class="fas fa-check"></i> Reserved Seating</li>
              <li><i class="fas fa-check"></i> High-Speed Wi-Fi</li>
              <li><i class="fas fa-check"></i> Locker Access</li>
              <li><i class="fas fa-times"></i> Book Borrowing</li>
            </ul>
            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Join Now</button>
          </div>

          <div class="pricing-card">
            <div class="pricing-name">Yearly Pass</div>
            <div class="pricing-price">₹<?php echo htmlspecialchars($yearlyPrice); ?></div>
            <ul class="pricing-features">
              <li><i class="fas fa-check"></i> 365 Days Access</li>
              <li><i class="fas fa-check"></i> Premium Cabin</li>
              <li><i class="fas fa-check"></i> High-Speed Wi-Fi</li>
              <li><i class="fas fa-check"></i> Personal Locker</li>
              <li><i class="fas fa-check"></i> Book Borrowing (2/month)</li>
            </ul>
            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Join Now</button>
          </div>
        </div>
      </div>

      <!-- Premium Amenities -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-star"></i> Premium Amenities</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 mt-2">
          <?php foreach (array_slice($features, 0, 8) as $feature): ?>
            <div class="feature-card">
              <div class="feature-icon"><i class="fas <?php echo $feature['icon']; ?>"></i></div>
              <div><?php echo htmlspecialchars($feature['text']); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="sidebar">
      <!-- Booking Card -->
      <div class="card booking-card fade-in">
        <h2 class="card-title"><i class="fas fa-calendar-alt"></i> Reserve Your Seat</h2>
        <ul class="info-list">
          <li><i class="fas fa-map-marker-alt"></i> <strong>Location:</strong>
            <?php echo htmlspecialchars($library['locationn']); ?></li>
          <li><i class="fas fa-phone"></i> <strong>Contact:</strong>
            <?php echo htmlspecialchars($library['contact_number']); ?></li>
          <li><i class="fas fa-clock"></i> <strong>Operating Hours:</strong>
            <?php echo htmlspecialchars($operatingHours); ?></li>
          <li><i class="fas fa-chair"></i> <strong>Available Seats:</strong>
            <?php echo htmlspecialchars($availableSeats); ?></li>
        </ul>



        <!-- <button class="btn-primary"><i class="fas fa-check-circle"></i> Book Now</button> -->

        <?php if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
          <button
            onclick="openBookingModal('<?= $library['id'] ?>', 'libraries', '<?= htmlspecialchars($library['email_address']) ?>')"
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

      <!-- Library Rules -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-clipboard-list"></i> Library Rules</h2>
        <ul class="info-list">
          <?php if (!empty($library['library_rules'])): ?>
            <?php
            $rules = explode(',', $library['library_rules']);
            foreach ($rules as $rule):
              $rule = trim($rule);
              if (!empty($rule)):
                ?>
                <li><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($rule); ?></li>
                <?php
              endif;
            endforeach;
            ?>
          <?php else: ?>
            <li><i class="fas fa-volume-mute"></i> Maintain silence</li>
            <li><i class="fas fa-mobile-alt"></i> Phones on silent mode</li>
            <li><i class="fas fa-utensils"></i> No food in reading hall</li>
            <li><i class="fas fa-id-card"></i> Carry ID card always</li>
            <li><i class="fas fa-clock"></i> Follow timing strictly</li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Additional Services -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-concierge-bell"></i> Additional Services</h2>
        <ul class="info-list">
          <?php foreach ($allServices as $service): ?>
            <li><i class="fas <?php echo $service['icon']; ?>"></i> <?php echo htmlspecialchars($service['text']); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Social Media -->
      <div class="card fade-in">
        <h2 class="card-title"><i class="fas fa-hashtag"></i> Connect With Us</h2>
        <div style="display: flex; justify-content: space-around; margin-top: 15px;">
          <?php if (!empty($library['facebook_url'])): ?>
            <a href="<?php echo htmlspecialchars($library['facebook_url']); ?>" target="_blank"
              style="color: #3b5998; font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
          <?php else: ?>
            <a href="#" style="color: #3b5998; font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
          <?php endif; ?>

          <?php if (!empty($library['twitter_url'])): ?>
            <a href="<?php echo htmlspecialchars($library['twitter_url']); ?>" target="_blank"
              style="color: #1da1f2; font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
          <?php else: ?>
            <a href="#" style="color: #1da1f2; font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
          <?php endif; ?>

          <?php if (!empty($library['instagram_url'])): ?>
            <a href="<?php echo htmlspecialchars($library['instagram_url']); ?>" target="_blank"
              style="color: #e1306c; font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
          <?php else: ?>
            <a href="#" style="color: #e1306c; font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
          <?php endif; ?>

          <?php if (!empty($library['youtube_url'])): ?>
            <a href="<?php echo htmlspecialchars($library['youtube_url']); ?>" target="_blank"
              style="color: #ff0000; font-size: 1.5rem;"><i class="fab fa-youtube"></i></a>
          <?php else: ?>
            <a href="#" style="color: #ff0000; font-size: 1.5rem;"><i class="fab fa-youtube"></i></a>
          <?php endif; ?>
        </div>
        <p style="text-align: center; margin-top: 15px; font-size: 0.9rem; color: #64748b;">
          Follow us for updates and events!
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
  function changeMainImage(element) {
    document.getElementById('mainImage').src = element.src;
  }

  let currentSlide = 0;
  const slides = document.querySelectorAll('.carousel-item');
  const totalSlides = slides.length;

  function moveSlide(n) {
    currentSlide = (currentSlide + n + totalSlides) % totalSlides;
    document.getElementById('carouselInner').style.transform = `translateX(-${currentSlide * 100}%)`;
  }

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