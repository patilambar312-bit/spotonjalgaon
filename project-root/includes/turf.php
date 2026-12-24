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
// Get turf ID from URL, default to 15 for testing if not set
$turf_id = isset($_GET['id']) ? intval($_GET['id']) : 15;

try {
    // Fetch turf details
    $stmt = $pdo->prepare("SELECT * FROM turfs WHERE id = ?");
    $stmt->execute([$turf_id]);
    $turf = $stmt->fetch();

    if (!$turf) {
        die("Turf not found.");
    }

    // Fetch turf images
    $stmt_img = $pdo->prepare("SELECT image_path FROM turf_images WHERE turf_id = ?");
    $stmt_img->execute([$turf_id]);
    $images = $stmt_img->fetchAll(PDO::FETCH_COLUMN);

    // Set default images if none found
    if (empty($images)) {
        $images = [
            'https://images.unsplash.com/photo-1556056504-5c7696c4c28d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            'https://images.unsplash.com/photo-1626248801379-51a0748a5f96?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
        ];
    }

    // Calculate sports count
    $sport_count = 0;
    if ($turf['sport_football'])
        $sport_count++;
    if ($turf['sport_cricket'])
        $sport_count++;
    if ($turf['sport_hockey'])
        $sport_count++;
    if ($turf['sport_box_cricket'])
        $sport_count++;
    if ($turf['sport_other'])
        $sport_count++;

    // Calculate opening hours (dynamic from available_time_slots)
    $opening_hours = "N/A";
    if (!empty($turf['available_time_slots'])) {
        // Assuming format like "9:00 AM - 5:00 PM" or "9:00-17:00"
        $slots = explode('-', $turf['available_time_slots']);
        if (count($slots) >= 2) {
            $start = trim($slots[0]);
            $end = trim($slots[1]);
            // Simple calculation for hours open
            $opening_hours = "Custom"; // You can add actual hour calculation here
        }
    }

    // Parse features from the features column if it exists
    $dynamic_features = [];
    if (!empty($turf['features'])) {
        $features_list = explode(',', $turf['features']);
        foreach ($features_list as $feature) {
            $feature = trim($feature);
            if (!empty($feature)) {
                $dynamic_features[] = $feature;
            }
        }
    }

    // Parse amenities from the amenities column if it exists
    $dynamic_amenities = [];
    if (!empty($turf['amenities'])) {
        $amenities_list = explode(',', $turf['amenities']);
        foreach ($amenities_list as $amenity) {
            $amenity = trim($amenity);
            if (!empty($amenity)) {
                $dynamic_amenities[] = $amenity;
            }
        }
    }

    // Default tagline if none provided
    $tagline = !empty($turf['spot_description'])
        ? '"' . htmlspecialchars(substr($turf['spot_description'], 0, 100)) . '..."'
        : '"Where champions train and memories are made"';

} catch (PDOException $e) {
    die("Error fetching data: " . $e->getMessage());
}
?>
<?php include "../layouts/navbar.php"; ?>
<style>
    :root {
        --primary: #10b981;
        --primary-dark: #059669;
        --secondary: #f59e0b;
        --accent: #3b82f6;
        --light: #f8fafc;
        --dark: #1e293b;
    }

    body {
        font-family: 'Fredoka', sans-serif;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        color: var(--dark);
        min-height: 100vh;
    }

    .turf-container {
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
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.2);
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

    .turf-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
    }

    .turf-subtitle {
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

    .sports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .sport-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .sport-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .sport-image {
        height: 160px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
    }

    .sport-content {
        padding: 20px;
    }

    .sport-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--dark);
    }

    .sport-features {
        list-style: none;
        padding: 0;
        margin-bottom: 15px;
    }

    .sport-features li {
        padding: 5px 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }

    .sport-features i {
        color: var(--accent);
    }

    .sport-capacity {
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

        .sports-grid {
            grid-template-columns: 1fr;
        }

        .pricing-tiers {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="turf-container">
    <!-- Header Section -->
    <!-- Header Section -->
    <div class="header fade-in">
        <h1 class="turf-title"><?php echo htmlspecialchars($turf['turf_name']); ?></h1>

        <div class="stats">
            <div class="stat-item">
                <span class="stat-value"><?php echo $sport_count; ?>+</span>
                <span class="stat-label">Sports Fields</span>
            </div>
            <div class="stat-item">
                <span class="stat-value">
                    <?php
                    // Calculate hours from available_time_slots if possible
                    echo !empty($opening_hours) ? htmlspecialchars($opening_hours) : '16hrs';
                    ?>
                </span>
                <span class="stat-label">Daily Open</span>
            </div>
            <div class="stat-item">
                <span class="stat-value">
                    <?php echo !empty($turf['rating']) ? number_format($turf['rating'], 1) . '★' : '4.1★'; ?>
                </span>
                <span class="stat-label">Rating</span>
            </div>
        </div>
        <p class="tagline"><?php echo $tagline; ?></p>
    </div>

    <div class="content-grid">
        <div class="main-content">
            <!-- Image Gallery -->
            <div class="card fade-in">
                <h2 class="card-title"><i class="fas fa-images"></i> Our Facilities</h2>

                <!-- Desktop Gallery -->
                <div class="desktop-gallery">
                    <div class="main-image">
                        <?php
                        $mainImgPath = $images[0];
                        if (!filter_var($mainImgPath, FILTER_VALIDATE_URL)) {
                            $mainImgPath = "../admin/" . $mainImgPath;
                        }
                        ?>
                        <img id="mainImage" src="<?php echo htmlspecialchars($mainImgPath); ?>" alt="Main Turf Image">
                    </div>
                    <div class="thumbnails">
                        <?php foreach (array_slice($images, 1, 3) as $img): ?>
                            <?php
                            $thumbPath = $img;
                            if (!filter_var($thumbPath, FILTER_VALIDATE_URL)) {
                                $thumbPath = "../admin/" . $thumbPath;
                            }
                            ?>
                            <img class="thumbnail" src="<?php echo htmlspecialchars($thumbPath); ?>"
                                onclick="changeMainImage(this)" alt="Turf Thumbnail">
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Mobile Carousel -->
                <div class="carousel">
                    <div class="carousel-inner" id="carouselInner">
                        <?php foreach ($images as $img): ?>
                            <?php
                            $carouselPath = $img;
                            if (!filter_var($carouselPath, FILTER_VALIDATE_URL)) {
                                $carouselPath = "../admin/" . $carouselPath;
                            }
                            ?>
                            <div class="carousel-item"><img src="<?php echo htmlspecialchars($carouselPath); ?>"
                                    alt="Image">
                            </div>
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
                <h2 class="card-title"><i class="fas fa-tag"></i> Pricing Plans</h2>
                <div class="pricing-tiers">
                    <?php if (!empty($turf['price_per_hour'])): ?>
                        <div class="pricing-card <?php echo empty($turf['membership_price']) ? 'popular' : ''; ?>">
                            <?php if (empty($turf['membership_price'])): ?>
                                <div class="popular-badge">Most Popular</div>
                            <?php endif; ?>
                            <div class="pricing-name">Hourly Booking</div>
                            <div class="pricing-price">₹<?php echo number_format($turf['price_per_hour'], 2); ?></div>
                            <ul class="pricing-features">
                                <li><i class="fas fa-check"></i> Full Turf Access</li>
                                <li><i class="fas fa-check"></i> Standard Amenities</li>
                                <li><i class="fas fa-check"></i> Flexible Slots</li>
                            </ul>
                            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Book Now</button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($turf['membership_price'])): ?>
                        <div class="pricing-card popular">
                            <div class="popular-badge">Best Value</div>
                            <div class="pricing-name">Monthly Membership</div>
                            <div class="pricing-price">₹<?php echo number_format($turf['membership_price'], 2); ?>/mo
                            </div>
                            <ul class="pricing-features">
                                <li><i class="fas fa-check"></i> Unlimited Access</li>
                                <li><i class="fas fa-check"></i> All Amenities</li>
                                <li><i class="fas fa-check"></i> Priority Booking</li>
                                <li><i class="fas fa-check"></i> Discounts on Events</li>
                            </ul>
                            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Book Now</button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($turf['tournament_price'])): ?>
                        <div class="pricing-card">
                            <div class="pricing-name">Tournament Package</div>
                            <div class="pricing-price">₹<?php echo number_format($turf['tournament_price'], 2); ?></div>
                            <ul class="pricing-features">
                                <li><i class="fas fa-check"></i> Full Day Booking</li>
                                <li><i class="fas fa-check"></i> Event Management</li>
                                <li><i class="fas fa-check"></i> Equipment Included</li>
                                <li><i class="fas fa-check"></i> Referee Services</li>
                            </ul>
                            <button class="btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">Book Now</button>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Premium Amenities -->

            <div class="card fade-in">
                <h2 class="card-title"><i class="fas fa-star"></i> Premium Amenities</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 mt-2">
                    <?php
                    // Start with an empty features array
                    $features = [];

                    // Parse amenities from the amenities column (comma-separated)
                    if (!empty($turf['amenities'])) {
                        $amenities_list = explode(',', $turf['amenities']);
                        foreach ($amenities_list as $amenity) {
                            $amenity = trim($amenity);
                            if (!empty($amenity)) {
                                // Smart icon mapping based on amenity name
                                $icon = 'fa-check-circle'; // default icon
                    
                                // Map common amenity names to appropriate icons
                                $lower_amenity = strtolower($amenity);

                                if (str_contains($lower_amenity, 'parking') || str_contains($lower_amenity, 'car')) {
                                    $icon = 'fa-parking';
                                } elseif (str_contains($lower_amenity, 'seating') || str_contains($lower_amenity, 'lounge') || str_contains($lower_amenity, 'sofa') || str_contains($lower_amenity, 'couch')) {
                                    $icon = 'fa-couch';
                                } elseif (str_contains($lower_amenity, 'light') || str_contains($lower_amenity, 'flood') || str_contains($lower_amenity, 'night')) {
                                    $icon = 'fa-lightbulb';
                                } elseif (str_contains($lower_amenity, 'cafe') || str_contains($lower_amenity, 'food') || str_contains($lower_amenity, 'restaurant') || str_contains($lower_amenity, 'snack') || str_contains($lower_amenity, 'beverage')) {
                                    $icon = 'fa-utensils';
                                } elseif (str_contains($lower_amenity, 'wifi') || str_contains($lower_amenity, 'internet') || str_contains($lower_amenity, 'wi-fi')) {
                                    $icon = 'fa-wifi';
                                } elseif (str_contains($lower_amenity, 'shower')) {
                                    $icon = 'fa-shower';
                                } elseif (str_contains($lower_amenity, 'locker') || str_contains($lower_amenity, 'storage')) {
                                    $icon = 'fa-lock';
                                } elseif (str_contains($lower_amenity, 'first aid') || str_contains($lower_amenity, 'medical') || str_contains($lower_amenity, 'doctor')) {
                                    $icon = 'fa-first-aid';
                                } elseif (str_contains($lower_amenity, 'water') || str_contains($lower_amenity, 'drink') || str_contains($lower_amenity, 'cooler')) {
                                    $icon = 'fa-tint';
                                } elseif (str_contains($lower_amenity, 'music') || str_contains($lower_amenity, 'sound') || str_contains($lower_amenity, 'speaker')) {
                                    $icon = 'fa-music';
                                } elseif (str_contains($lower_amenity, 'tv') || str_contains($lower_amenity, 'screen') || str_contains($lower_amenity, 'television')) {
                                    $icon = 'fa-tv';
                                } elseif (str_contains($lower_amenity, 'ac') || str_contains($lower_amenity, 'air conditioning')) {
                                    $icon = 'fa-snowflake';
                                } elseif (str_contains($lower_amenity, 'heater')) {
                                    $icon = 'fa-temperature-high';
                                } elseif (str_contains($lower_amenity, 'restroom') || str_contains($lower_amenity, 'toilet') || str_contains($lower_amenity, 'washroom')) {
                                    $icon = 'fa-restroom';
                                } elseif (str_contains($lower_amenity, 'changing') || str_contains($lower_amenity, 'dressing')) {
                                    $icon = 'fa-tshirt';
                                } elseif (str_contains($lower_amenity, 'coach') || str_contains($lower_amenity, 'trainer')) {
                                    $icon = 'fa-user-tie';
                                } elseif (str_contains($lower_amenity, 'security') || str_contains($lower_amenity, 'guard')) {
                                    $icon = 'fa-shield-alt';
                                } elseif (str_contains($lower_amenity, 'power') || str_contains($lower_amenity, 'charging')) {
                                    $icon = 'fa-plug';
                                }

                                $features[] = ['icon' => $icon, 'text' => $amenity];
                            }
                        }
                    }

                    // Add floodlights as a special amenity if night games are available
                    if ($turf['lighting_night_games']) {
                        // Check if floodlights is already in amenities
                        $has_floodlights = false;
                        foreach ($features as $feature) {
                            if (
                                stripos($feature['text'], 'light') !== false ||
                                stripos($feature['text'], 'flood') !== false ||
                                stripos($feature['text'], 'night') !== false
                            ) {
                                $has_floodlights = true;
                                break;
                            }
                        }

                        if (!$has_floodlights) {
                            $features[] = ['icon' => 'fa-lightbulb', 'text' => 'Floodlights for Night Games'];
                        }
                    }

                    // If no amenities found in database, show default amenities
                    if (empty($features)) {
                        $features = [
                            ['icon' => 'fa-parking', 'text' => 'Ample Parking'],
                            ['icon' => 'fa-couch', 'text' => 'Comfortable Seating'],
                            ['icon' => 'fa-utensils', 'text' => 'Food & Beverage'],
                            ['icon' => 'fa-shower', 'text' => 'Shower Facilities'],
                            ['icon' => 'fa-first-aid', 'text' => 'First Aid'],
                            ['icon' => 'fa-check-circle', 'text' => 'Premium Surface'],
                        ];

                        // Add floodlights if applicable
                        if ($turf['lighting_night_games']) {
                            $features[] = ['icon' => 'fa-lightbulb', 'text' => 'Floodlights'];
                        }
                    }

                    // Display features (limit to 8 for good layout)
                    $display_features = array_slice($features, 0, 8);

                    foreach ($display_features as $feature):
                        if (!empty($feature['text'])):
                            ?>
                            <div class="feature-card">
                                <div class="feature-icon"><i class="fas <?php echo $feature['icon']; ?>"></i></div>
                                <div><?php echo htmlspecialchars($feature['text']); ?></div>
                            </div>
                            <?php
                        endif;
                    endforeach;

                    // Show "more" indicator if there are more than 8 amenities
                    if (count($features) > 8):
                        ?>
                        <div class="feature-card" style="cursor: pointer;" onclick="showAllAmenities()">
                            <div class="feature-icon"><i class="fas fa-plus"></i></div>
                            <div>+<?php echo (count($features) - 8); ?> More</div>
                        </div>
                        <?php
                    endif;
                    ?>
                </div>

                <?php if (count($features) > 8): ?>
                    <div id="allAmenities" style="display: none; margin-top: 20px;">
                        <h3 class="text-lg font-semibold mb-3">All Amenities</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                            <?php foreach ($features as $feature): ?>
                                <?php if (!empty($feature['text'])): ?>
                                    <div class="feature-card">
                                        <div class="feature-icon"><i class="fas <?php echo $feature['icon']; ?>"></i></div>
                                        <div><?php echo htmlspecialchars($feature['text']); ?></div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Available Sports -->
            <div class="card fade-in">
                <h2 class="card-title"><i class="fas fa-futbol"></i> Available Sports</h2>
                <div class="sports-grid">
                    <?php
                    $sports_list = [
                        'sport_football' => ['name' => 'Football', 'icon' => 'fa-futbol'],
                        'sport_cricket' => ['name' => 'Cricket', 'icon' => 'fa-baseball-ball'],
                        'sport_box_cricket' => ['name' => 'Box Cricket', 'icon' => 'fa-baseball-ball'],
                        'sport_hockey' => ['name' => 'Hockey', 'icon' => 'fa-hockey-puck'],
                        'sport_other' => ['name' => 'Other Sports', 'icon' => 'fa-running'],
                    ];

                    foreach ($sports_list as $key => $data):
                        if ($turf[$key]):
                            ?>
                            <div class="sport-card">
                                <div class="sport-image">
                                    <i class="fas <?php echo $data['icon']; ?>"></i>
                                </div>
                                <div class="sport-content">
                                    <div class="sport-title"><?php echo $data['name']; ?></div>
                                    <ul class="sport-features">
                                        <?php if (!empty($turf['turf_dimensions_surface'])): ?>
                                            <li><i class="fas fa-ruler-combined"></i>
                                                <?php echo htmlspecialchars($turf['turf_dimensions_surface']); ?></li>
                                        <?php endif; ?>

                                        <?php if (!empty($dynamic_features)): ?>
                                            <?php foreach (array_slice($dynamic_features, 0, 2) as $feature): ?>
                                                <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($feature); ?></li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li><i class="fas fa-check"></i> Professional grade surface</li>
                                            <li><i class="fas fa-check"></i> Equipment available on rent</li>
                                        <?php endif; ?>

                                        <?php if ($turf['lighting_night_games']): ?>
                                            <li><i class="fas fa-lightbulb"></i> Night games available</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; endforeach; ?>
                </div>
            </div>
        </div>

        <div class="sidebar">
            <!-- Booking Card -->
            <!-- Booking Card -->
            <div class="card booking-card fade-in">
                <h2 class="card-title"><i class="fas fa-calendar-alt"></i> Book Your Slot</h2>
                <div class="stats" style="margin-top: 0; margin-bottom: 20px;">
                    <?php if (!empty($turf['matches_hosted'])): ?>
                        <div class="stat-item">
                            <span class="stat-value"><?php echo number_format($turf['matches_hosted']); ?>+</span>
                            <span class="stat-label">Matches Hosted</span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($turf['happy_players'])): ?>
                        <div class="stat-item">
                            <span class="stat-value"><?php echo number_format($turf['happy_players']); ?>+</span>
                            <span class="stat-label">Happy Players</span>
                        </div>
                    <?php endif; ?>
                </div>

                <ul class="info-list">
                    <li><i class="fas fa-map-marker-alt"></i> <strong>Location:</strong>
                        <?php echo htmlspecialchars($turf['location']); ?></li>
                    <li><i class="fas fa-phone"></i> <strong>Contact:</strong>
                        <?php echo htmlspecialchars($turf['contact_number']); ?></li>
                    <li><i class="fas fa-clock"></i> <strong>Opening Hours:</strong>
                        <?php echo htmlspecialchars($turf['available_time_slots']); ?></li>
                    <li><i class="fas fa-envelope"></i> <strong>Email:</strong>
                        <?php echo htmlspecialchars($turf['email_address']); ?></li>
                </ul>

                <?php if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
                    <button
                        onclick="openBookingModal('<?= $turf['id'] ?>', 'turfs', '<?= htmlspecialchars($turf['email_address']) ?>')"
                        class="btn-primary"><i class="fas fa-calendar-check"></i>
                        Book Now
                    </button>

                <?php else: ?>
                    <button onclick="window.location.href='../login/signIn.html'"
                        class="mt-4 px-6 py-3 bg-gray-600 text-white font-semibold rounded-lg shadow-md hover:bg-gray-700 transition duration-300 ease-in-out transform hover:scale-105">
                        🔒 Login to Book
                    </button>
                <?php endif; ?>
            </div>

            <!-- Turf Rules -->
            <div class="card fade-in">
                <h2 class="card-title"><i class="fas fa-clipboard-list"></i> Turf Rules</h2>
                <ul class="info-list">
                    <?php
                    if (!empty($turf['turf_rules'])) {
                        $rules = explode("\n", $turf['turf_rules']);
                        foreach ($rules as $rule) {
                            $rule = trim($rule);
                            if (!empty($rule)) {
                                echo '<li><i class="fas fa-check-circle"></i> ' . htmlspecialchars($rule) . '</li>';
                            }
                        }
                    } else {
                        // Default rules if none in database
                        echo '<li><i class="fas fa-shoe-prints"></i> Sports shoes mandatory</li>';
                        echo '<li><i class="fas fa-clock"></i> Arrive 15 minutes before</li>';
                        echo '<li><i class="fas fa-ban"></i> No metal cleats</li>';
                        echo '<li><i class="fas fa-trash"></i> Keep turf clean</li>';
                        echo '<li><i class="fas fa-users"></i> Respect other players</li>';
                    }
                    ?>
                </ul>
            </div>

            <!-- Additional Facilities -->
            <!-- Additional Facilities -->
            <div class="card fade-in">
                <h2 class="card-title"><i class="fas fa-concierge-bell"></i> Additional Facilities</h2>
                <ul class="info-list">
                    <?php
                    // Use dynamic amenities if available, otherwise fallback to defaults
                    if (!empty($dynamic_amenities)) {
                        $amenity_icons = [
                            'Changing Rooms' => 'fa-tshirt',
                            'Shower' => 'fa-shower',
                            'Food' => 'fa-utensils',
                            'Wi-Fi' => 'fa-wifi',
                            'Parking' => 'fa-parking',
                            'First Aid' => 'fa-first-aid',
                            'Lockers' => 'fa-lock',
                            'Drinking Water' => 'fa-tint',
                            'Restrooms' => 'fa-restroom'
                        ];

                        foreach ($dynamic_amenities as $amenity) {
                            $icon = 'fa-check-circle'; // default icon
                            foreach ($amenity_icons as $key => $icon_class) {
                                if (stripos($amenity, $key) !== false) {
                                    $icon = $icon_class;
                                    break;
                                }
                            }
                            echo '<li><i class="fas ' . $icon . '"></i> ' . htmlspecialchars($amenity) . '</li>';
                        }
                    } else {
                        // Default amenities
                        echo '<li><i class="fas fa-tshirt"></i> Changing Rooms</li>';
                        echo '<li><i class="fas fa-shower"></i> Shower Facilities</li>';
                        echo '<li><i class="fas fa-utensils"></i> Food & Beverages</li>';
                        echo '<li><i class="fas fa-wifi"></i> Free Wi-Fi</li>';
                        echo '<li><i class="fas fa-parking"></i> Ample Parking</li>';
                        echo '<li><i class="fas fa-first-aid"></i> First Aid Kit</li>';
                    }
                    ?>
                </ul>
            </div>

            <!-- Social Media -->
            <div class="card fade-in">
                <h2 class="card-title"><i class="fas fa-hashtag"></i> Connect With Us</h2>
                <div style="display: flex; justify-content: space-around; margin-top: 15px;">
                    <?php if (!empty($turf['facebook_url'])): ?>
                        <a href="<?php echo htmlspecialchars($turf['facebook_url']); ?>" target="_blank"
                            style="color: #3b5998; font-size: 1.5rem;">
                            <i class="fab fa-facebook"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($turf['twitter_url'])): ?>
                        <a href="<?php echo htmlspecialchars($turf['twitter_url']); ?>" target="_blank"
                            style="color: #1da1f2; font-size: 1.5rem;">
                            <i class="fab fa-twitter"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($turf['instagram_url'])): ?>
                        <a href="<?php echo htmlspecialchars($turf['instagram_url']); ?>" target="_blank"
                            style="color: #e1306c; font-size: 1.5rem;">
                            <i class="fab fa-instagram"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($turf['website_url'])): ?>
                        <a href="<?php echo htmlspecialchars($turf['website_url']); ?>" target="_blank"
                            style="color: #4285f4; font-size: 1.5rem;">
                            <i class="fas fa-globe"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <p style="text-align: center; margin-top: 15px; font-size: 0.9rem; color: #64748b;">
                    Follow us for tournament updates and special offers
                </p>
            </div>
        </div>
    </div>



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
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Book this Spot
                            </h3>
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

        function showAllAmenities() {
            const allAmenitiesDiv = document.getElementById('allAmenities');
            if (allAmenitiesDiv) {
                if (allAmenitiesDiv.style.display === 'none') {
                    allAmenitiesDiv.style.display = 'block';
                    event.target.closest('.feature-card').style.display = 'none';
                } else {
                    allAmenitiesDiv.style.display = 'none';
                }
            }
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