<?php include "../layouts/navbar.php"; ?>
<link rel="stylesheet" href="../assets/css/allResults.css">


<?php
include '../config/db.php';

// Fetch all turfs
$sql = "SELECT * FROM turfs ORDER BY price_per_hour ASC";
$result = $conn->query($sql);

$turfs = [];

while ($row = $result->fetch_assoc()) {
  // For each turf, fetch one image (first image only)
  $turf_id = $row['id'];
  $img_sql = "SELECT image_path FROM turf_images WHERE turf_id = $turf_id LIMIT 1";
  $img_result = $conn->query($img_sql);

  $image_path = "default.jpg"; // fallback image
  if ($img_row = $img_result->fetch_assoc()) {
    $image_path = $img_row['image_path'];
  }

  // Add image path into the turf data
  $row['image_path'] = $image_path;
  $turfs[] = $row;
}
?>

<main class="results-page">
  <header class="results-header">
    <div class="results-eyebrow">Turfs in Jalgaon</div>
    <div class="results-title-row">
      <h1 class="results-title">Book a turf for your next match</h1>
      <div class="results-count-pill">
        <i class="fas fa-futbol"></i>
        <span><?= count($turfs) ?> turfs available</span>
      </div>
    </div>
    <p class="results-subtitle">
      Find well-maintained football and cricket turfs across Jalgaon. Check locations, amenities and hourly pricing before you book.
    </p>
  </header>

  <section class="results-toolbar">
    <div class="results-filters">
      <button type="button" class="filter-chip">
        <i class="fas fa-lightbulb"></i>
        <span>Floodlights</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-cloud-sun"></i>
        <span>All weather</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-shirt"></i>
        <span>Changing rooms</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-mug-hot"></i>
        <span>Snacks & drinks</span>
      </button>
    </div>
    <div class="results-sort">
      <span>Sort by</span>
      <select aria-label="Sort turfs">
        <option>Price (low to high)</option>
        <option>Price (high to low)</option>
        <option>Rating</option>
        <option>Newest</option>
      </select>
    </div>
  </section>

  <?php foreach ($turfs as $turf): ?>
    <section class="caard">

      <img src="../admin/<?= htmlspecialchars($turf['image_path']) ?>" alt="Turf image">
      <div class="info">
        <a href="turf.php?id=<?= urlencode($turf['id']) ?>">
          <h3><?= htmlspecialchars($turf['turf_name']) ?></h3>
        </a>
        <p class="location">
          <i class="fas fa-location-dot"></i>
          <span><?= htmlspecialchars($turf['location']) ?></span>
        </p>
        <div class="features-list">
          <?php if (!empty($turf['feature1'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($turf['feature1']) ?></span>
          <?php endif; ?>
          <?php if (!empty($turf['feature2'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($turf['feature2']) ?></span>
          <?php endif; ?>
          <?php if (!empty($turf['feature3'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($turf['feature3']) ?></span>
          <?php endif; ?>
        </div>

        <a href="turf.php?id=<?= urlencode($turf['id']) ?>" class="show-more">View details</a>
      </div>

      <aside class="price-col">
        <div class="rating-wrapper">
          <span class="rating-badge">
            <i class="fas fa-star"></i>
            <span><?= rand(3, 5) ?>.0</span>
          </span>
          <p class="owner-label">
            <i class="fas fa-user-circle"></i>
            Owner: <?= htmlspecialchars($turf['owner_name'] ?? 'N/A') ?>
          </p>
        </div>
        <div class="price-block">
          <span class="from">Price from</span><br>
          <span class="amount">₹<?= htmlspecialchars($turf['price_per_hour']) ?></span><br>
          <span class="stay">per hour</span>
        </div>
        <a href="turf.php?id=<?= urlencode($turf['id']) ?>">
          <button class="cta-btn">
            <i class="fas fa-futbol"></i>
            <span>See availability</span>
          </button>
        </a>
      </aside>

    </section>

  <?php endforeach; ?>
</main>

<?php include "../layouts/footer.php"; ?>