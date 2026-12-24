<?php include "../layouts/navbar.php"; ?>
<link rel="stylesheet" href="../assets/css/allResults.css">


<?php
include '../config/db.php';


// Fetch all gaming zones
$sql = "SELECT * FROM libraries ORDER BY price_per_hour ASC";
$result = $conn->query($sql);

$zones = [];

while ($row = $result->fetch_assoc()) {
  // For each zone, fetch one image (first image only)
  $library_id = $row['id'];
  $img_sql = "SELECT image_path FROM libraries_images WHERE library_id = $library_id LIMIT 1"; // Changed to turf_id
  $img_result = $conn->query($img_sql);

  $image_path = "default.jpg"; // fallback image
  if ($img_row = $img_result->fetch_assoc()) {
    $image_path = $img_row['image_path'];
  }

  // Add image path into the zone data
  $row['image_path'] = $image_path;
  $libraries[] = $row;
}
?>

<main class="results-page">
  <header class="results-header">
    <div class="results-eyebrow">Libraries in Jalgaon</div>
    <div class="results-title-row">
      <h1 class="results-title">Find your ideal reading & study spot</h1>
      <div class="results-count-pill">
        <i class="fas fa-book-open"></i>
        <span><?= count($libraries) ?> libraries available</span>
      </div>
    </div>
    <p class="results-subtitle">
      Discover quiet, comfortable libraries in Jalgaon with Wi‑Fi, AC, and long-hour seating. Compare locations, amenities and hourly pricing.
    </p>
  </header>

  <section class="results-toolbar">
    <div class="results-filters">
      <button type="button" class="filter-chip">
        <i class="fas fa-volume-mute"></i>
        <span>Silent zones</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-clock"></i>
        <span>Open late</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-wind"></i>
        <span>AC reading rooms</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-wifi"></i>
        <span>Wi‑Fi available</span>
      </button>
    </div>
    <div class="results-sort">
      <span>Sort by</span>
      <select aria-label="Sort libraries">
        <option>Price (low to high)</option>
        <option>Price (high to low)</option>
        <option>Rating</option>
        <option>Newest</option>
      </select>
    </div>
  </section>

  <!-- Card list -->
  <?php foreach ($libraries as $library): ?>
    <section class="caard">
      <img src="../admin/<?= htmlspecialchars($library['image_path']) ?>" alt="Library image">
      <div class="info">
        <a href="library.php?id=<?= urlencode($library['id']) ?>">
          <h3><?= htmlspecialchars($library['library_name']) ?></h3>
        </a>
        <p class="location">
          <i class="fas fa-location-dot"></i>
          <span><?= htmlspecialchars($library['location']) ?></span>
        </p>
        <div class="features-list">
          <?php if (!empty($library['feature1'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($library['feature1']) ?></span>
          <?php endif; ?>
          <?php if (!empty($library['feature2'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($library['feature2']) ?></span>
          <?php endif; ?>
          <?php if (!empty($library['feature3'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($library['feature3']) ?></span>
          <?php endif; ?>
        </div>
        <a href="library.php?id=<?= urlencode($library['id']) ?>" class="show-more">View details</a>
      </div>

      <aside class="price-col">
        <div class="rating-wrapper">
          <span class="rating-badge">
            <i class="fas fa-star"></i>
            <span><?= rand(3, 5) ?>.0</span>
          </span>
          <p class="owner-label">
            <i class="fas fa-user-circle"></i>
            Owner: <?= htmlspecialchars($library['owner_name'] ?? 'N/A') ?>
          </p>
        </div>
        <div class="price-block">
          <span class="from">Price from</span><br>
          <span class="amount">₹<?= htmlspecialchars($library['monthly_price']) ?></span><br>
          <span class="stay">Per month</span>
        </div>
        <a href="library.php?id=<?= urlencode($library['id']) ?>">
          <button class="cta-btn">
            <i class="fas fa-book-open"></i>
            <span>See availability</span>
          </button>
        </a>
      </aside>
    </section>
  <?php endforeach; ?>
</main>

<?php include "../layouts/footer.php"; ?> 