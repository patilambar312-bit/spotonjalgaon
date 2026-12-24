<?php include "../layouts/navbar.php"; ?>
<link rel="stylesheet" href="../assets/css/allResults.css">

<?php
include '../config/db.php';

// Fetch all gaming zones
$sql = "SELECT * FROM gaming_zones ORDER BY price_per_hour ASC";
$result = $conn->query($sql);

$zones = [];

while ($row = $result->fetch_assoc()) {
  // For each zone, fetch one image (first image only)
  $zone_id = $row['id'];
  $img_sql = "SELECT image_path FROM gaming_zone_images WHERE gaming_zone_id = $zone_id LIMIT 1";
  $img_result = $conn->query($img_sql);

  $image_path = "default.jpg"; // fallback image
  if ($img_row = $img_result->fetch_assoc()) {
    $image_path = $img_row['image_path'];
  }

  // Add image path into the zone data
  $row['image_path'] = $image_path;
  $zones[] = $row;
}
?>

<main class="results-page">
  <header class="results-header">
    <div class="results-eyebrow">Gaming zones in Jalgaon</div>
    <div class="results-title-row">
      <h1 class="results-title">Find your next gaming session</h1>
      <div class="results-count-pill">
        <i class="fas fa-gamepad"></i>
        <span><?= count($zones) ?> zones available</span>
      </div>
    </div>
    <p class="results-subtitle">
      Browse console, PC and VR gaming lounges in Jalgaon. Compare prices, locations and amenities before you book.
    </p>
  </header>

  <section class="results-toolbar">
    <div class="results-filters">
      <button type="button" class="filter-chip">
        <i class="fas fa-clock"></i>
        <span>Open late</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-tv"></i>
        <span>Console only</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-desktop"></i>
        <span>PC setups</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-mug-hot"></i>
        <span>Snacks available</span>
      </button>
    </div>
    <div class="results-sort">
      <span>Sort by</span>
      <select aria-label="Sort gaming zones">
        <option>Price (low to high)</option>
        <option>Price (high to low)</option>
        <option>Rating</option>
        <option>Newest</option>
      </select>
    </div>
  </section>

  <?php foreach ($zones as $zone): ?>

    <section class="caard">

      <img src="../admin/<?= htmlspecialchars($zone['image_path']) ?>" alt="Gaming zone image">

      <div class="info">
        <h3><?= htmlspecialchars($zone['zone_name']) ?></h3>
        <p class="location">
          <i class="fas fa-location-dot"></i>
          <span><?= htmlspecialchars($zone['location']) ?></span>
        </p>

        <div class="features-list">
          <?php if (!empty($zone['feature1'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($zone['feature1']) ?></span>
          <?php endif; ?>
          <?php if (!empty($zone['feature2'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($zone['feature2']) ?></span>
          <?php endif; ?>
          <?php if (!empty($zone['feature3'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($zone['feature3']) ?></span>
          <?php endif; ?>
        </div>

        <a href="gaming-zone.php?id=<?= urlencode($zone['id']) ?>" class="show-more">View details</a>
      </div>

      <aside class="price-col">
        <div class="rating-wrapper">
          <span class="rating-badge">
            <i class="fas fa-star"></i>
            <span><?= rand(3, 5) ?>.0</span>
          </span>
          <p class="owner-label">
            <i class="fas fa-user-circle"></i>
            Owner: <?= htmlspecialchars($zone['owner_name'] ?? 'N/A') ?>
          </p>
        </div>

        <div class="price-block">
          <span class="from">Price from</span><br>
          <span class="amount">₹<?= htmlspecialchars($zone['price_per_hour']) ?></span><br>
          <span class="stay">per hour</span>
        </div>

        <a href="gaming-zone.php?id=<?= urlencode($zone['id']) ?>">
          <button class="cta-btn">
            <i class="fas fa-gamepad"></i>
            <span>See availability</span>
          </button>
        </a>
      </aside>
    </section>

  <?php endforeach; ?>
</main>

<?php include "../layouts/footer.php"; ?>