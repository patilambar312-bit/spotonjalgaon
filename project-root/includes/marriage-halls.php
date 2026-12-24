<?php include "../layouts/navbar.php"; ?>
<link rel="stylesheet" href="../assets/css/allResults.css">

<?php
include '../config/db.php';

// Fetch all halls
$sql = "SELECT * FROM halls ORDER BY price ASC";
$result = $conn->query($sql);

$halls = [];

while ($row = $result->fetch_assoc()) {
  // For each hall, fetch one image (first image only)
  $hall_id = $row['id'];
  $img_sql = "SELECT image_path FROM halls_images WHERE hall_id = $hall_id LIMIT 1";
  $img_result = $conn->query($img_sql);

  $image_path = "default.jpg"; // fallback image
  if ($img_row = $img_result->fetch_assoc()) {
    $image_path = $img_row['image_path'];
  }

  // Add image path into the hall data
  $row['image_path'] = $image_path;
  $halls[] = $row;
}
?>

<main class="results-page">
  <header class="results-header">
    <div class="results-eyebrow">Marriage halls in Jalgaon</div>
    <div class="results-title-row">
      <h1 class="results-title">Find the perfect hall for your event</h1>
      <div class="results-count-pill">
        <i class="fas fa-champagne-glasses"></i>
        <span><?= count($halls) ?> halls available</span>
      </div>
    </div>
    <p class="results-subtitle">
      Explore marriage halls for weddings, receptions and functions across Jalgaon. Compare locations, amenities and pricing before you book.
    </p>
  </header>

  <section class="results-toolbar">
    <div class="results-filters">
      <button type="button" class="filter-chip">
        <i class="fas fa-building"></i>
        <span>Indoor halls</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-sun"></i>
        <span>Outdoor lawns</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-snowflake"></i>
        <span>AC halls</span>
      </button>
      <button type="button" class="filter-chip">
        <i class="fas fa-car"></i>
        <span>Parking available</span>
      </button>
    </div>
    <div class="results-sort">
      <span>Sort by</span>
      <select aria-label="Sort marriage halls">
        <option>Price (low to high)</option>
        <option>Price (high to low)</option>
        <option>Rating</option>
        <option>Newest</option>
      </select>
    </div>
  </section>

  <?php foreach ($halls as $hall): ?>
    <section class="caard">
      <img src="../admin/<?= htmlspecialchars($hall['image_path']) ?>" alt="Marriage hall image">

      <div class="info">
        <a href="marriage-hall.php?id=<?= urlencode($hall['id']) ?>">
          <h3><?= htmlspecialchars($hall['hall_name']) ?></h3>
        </a>
        <p class="location">
          <i class="fas fa-location-dot"></i>
          <span><?= htmlspecialchars($hall['location']) ?></span>
        </p>

        <div class="features-list">
          <?php if (!empty($hall['feature1'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($hall['feature1']) ?></span>
          <?php endif; ?>
          <?php if (!empty($hall['feature2'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($hall['feature2']) ?></span>
          <?php endif; ?>
          <?php if (!empty($hall['feature3'])): ?>
            <span class="feature-pill"><?= htmlspecialchars($hall['feature3']) ?></span>
          <?php endif; ?>
        </div>

        <a href="marriage-hall.php?id=<?= urlencode($hall['id']) ?>" class="show-more">
          View details
        </a>
      </div>

      <aside class="price-col">
        <div class="rating-wrapper">
          <span class="rating-badge">
            <i class="fas fa-star"></i>
            <span><?= rand(3, 5) ?>.0</span>
          </span>
          <p class="owner-label">
            <i class="fas fa-user-circle"></i>
            Owner: <?= htmlspecialchars($hall['owner_name'] ?? 'N/A') ?>
          </p>
        </div>

        <div class="price-block">
          <span class="from">Price from</span><br>
          <span class="amount">₹<?= htmlspecialchars($hall['price']) ?></span><br>
          <span class="stay">per event</span>
        </div>

        <a href="marriage-hall.php?id=<?= urlencode($hall['id']) ?>">
          <button class="cta-btn">
            <i class="fas fa-champagne-glasses"></i>
            <span>See availability</span>
          </button>
        </a>
      </aside>
    </section>
  <?php endforeach; ?>
</main>

<?php include "../layouts/footer.php"; ?>