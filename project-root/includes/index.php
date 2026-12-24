<?php include "../layouts/navbar.php"; ?>

<div class="index">

  <section class="hero">
    <div class="search-box">
      <div class="search-title">Search venues in Jalgaon</div>
      <div class="search-subtitle">Enter your dates to see the latest prices and deals</div>
      <form class="search-bar">
        <div class="search-section">
          <select id="spotType" name="spot-type" required>
            <option value="">Libraries, Turfs, etc.</option>
            <option value="libraries.php">Libraries</option>
            <option value="turfs.php">Turfs</option>
            <option value="gaming-zones.php">Gaming Zones</option>
            <option value="marriage-halls.php">Marriage Halls</option>
          </select>
        </div>
        <div class="search-section">
          <input type="text" name="date-range" placeholder="Sat 12 Jul — Mon 4 Aug" onfocus="(this.type='date')">
        </div>
        <div class="search-section">
          <input type="text" name="guests" placeholder="13 adult · 4 children">
        </div>
        <button type="button" class="search-btn" onclick="goToResults()">Search</button>
      </form>
    </div>
  </section>

  <script>
    function goToResults() {
      let selectedValue = document.getElementById("spotType").value;
      if (selectedValue) {
        window.location.href = selectedValue;
      } else {
        alert("Please select a spot type before searching.");
      }
    }
  </script>


  <style>
    .arrow-icon {
      color: #7c3848;
      font-size: 2.5rem;
      /* Increased size */
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: pointer;
      transition: transform 0.3s ease;
    }

    .arrow-icon:hover {
      transform: scale(1.15);
    }

    .arrow-column {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      padding-left: 25px;
    }

    .row-separator {
      width: 100%;
      text-align: center;
      margin: 60px 0;
      position: relative;
    }

    .row-separator::before {
      content: "✦ ✦ ✦";
      font-size: 1.2rem;
      color: #7c3848;
      letter-spacing: 1rem;
      display: flex;
      justify-content: center;
    }
  </style>



  <?php include '../config/db.php'; ?>

  <!-- Cards Section -->
  <div class="venue-showcase-component" style="background: #f2f4f6ff;">
    <div class="container">
      <?php

      $sql = "SELECT * FROM libraries ORDER BY price_per_hour ASC LIMIT 3";
      $result = $conn->query($sql);

      $libraries = [];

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
      <div class="py-5">
        <div class="d-none d-xl-block">

          <!-- LIBRARY -->
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="section-title h2">LIBRARY</h2>
            <a href="#" class="see-all-btn" onclick="window.location.href='libraries.php'">See all</a>
          </div>
          <div class="row g-4 align-items-center">

            <?php foreach ($libraries as $library): ?>

              <div class="col-md-4">

                <a href="library.php?id=<?= urlencode($library['id']) ?>" style="text-decoration: none; color: inherit;">

                  <div class="card">
                    <img src="../admin/<?= htmlspecialchars($library['image_path']) ?>" class="card-img-top"
                      alt="Library">
                    <div class="card-body text-center">
                      <h5 class="card-title"><?= htmlspecialchars($library['library_name']) ?></h5>
                    </div>
                  </div>
                </a>
              </div>
            <?php endforeach; ?>

            <div class="col-md-12 arrow-column" onclick="window.location.href='libraries.php'">
              <a class="arrow-icon">
                <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
          <div class="row-separator"></div>


          <!-- TURF -->

          <?php

          $sql = "SELECT * FROM turfs ORDER BY price_per_hour ASC LIMIT 3";
          $result = $conn->query($sql);

          $turfs = [];

          while ($row = $result->fetch_assoc()) {
            // For each zone, fetch one image (first image only)
            $turf_id = $row['id'];
            $img_sql = "SELECT image_path FROM turf_images WHERE turf_id = $turf_id LIMIT 1"; // Changed to turf_id
            $img_result = $conn->query($img_sql);

            $image_path = "default.jpg"; // fallback image
            if ($img_row = $img_result->fetch_assoc()) {
              $image_path = $img_row['image_path'];
            }

            // Add image path into the zone data
            $row['image_path'] = $image_path;
            $turfs[] = $row;
          }
          ?>

          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="section-title h2">TURF</h2>
            <a href="#" class="see-all-btn" onclick="window.location.href='turfs.php'">See all</a>
          </div>

          <div class="row g-4 align-items-center">

            <?php foreach ($turfs as $turf): ?>

              <div class="col-md-4">
                <a href="turf.php?id=<?= urlencode($turf['id']) ?>" style="text-decoration: none; color: inherit;">

                  <div class="card">
                    <img src="../admin/<?= htmlspecialchars($turf['image_path']) ?>" class="card-img-top" alt="Library">
                    <div class="card-body text-center">
                      <h5 class="card-title"><?= htmlspecialchars($turf['turf_name']) ?></h5>
                    </div>
                  </div>
                </a>
              </div>
            <?php endforeach; ?>

            <div class="col-md-12 arrow-column" onclick="window.location.href='turfs.php'">
              <a class="arrow-icon">
                <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>

            <div class="row-separator"></div>




            <!-- MARRRIAGE HALL -->


            <?php
            // Fetch all gaming zones
            $sql = "SELECT * FROM halls ORDER BY price ASC LIMIT 3";
            $result = $conn->query($sql);

            $halls = [];

            while ($row = $result->fetch_assoc()) {
              // For each zone, fetch one image (first image only)
              $hall_id = $row['id'];
              $img_sql = "SELECT image_path FROM halls_images WHERE hall_id = $hall_id LIMIT 1"; // Changed to turf_id
              $img_result = $conn->query($img_sql);

              $image_path = "default.jpg"; // fallback image
              if ($img_row = $img_result->fetch_assoc()) {
                $image_path = $img_row['image_path'];
              }

              // Add image path into the zone data
              $row['image_path'] = $image_path;
              $halls[] = $row;
            }
            ?>

            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2 class="section-title h2">MARRAIGE HALLS</h2>
              <a href="#" class="see-all-btn" onclick="window.location.href='marriage-halls.php'">See all</a>
            </div>
            <div class="row g-4 align-items-center">
              <?php foreach ($halls as $hall): ?>

                <div class="col-md-4">
                  <a href="marriage-hall.php?id=<?= urlencode($hall['id']) ?>"
                    style="text-decoration: none; color: inherit;">

                    <div class="card">
                      <img src="../admin/<?= htmlspecialchars($hall['image_path']) ?>" class="card-img-top" alt="Library">
                      <div class="card-body text-center">
                        <h5 class="card-title"><?= htmlspecialchars($hall['hall_name']) ?></h5>
                      </div>
                    </div>
                  </a>
                </div>
              <?php endforeach; ?>

              <div class="col-md-12 arrow-column" onclick="window.location.href='marriage-halls.php'">
                <a class="arrow-icon">
                  <i class="fas fa-arrow-circle-right"></i>
                </a>
              </div>

              <div class="row-separator"></div>




              <!-- GAMING ZONE -->

              <?php
              // include 'connection.php';
              
              // Fetch all gaming zones
              $sql = "SELECT * FROM gaming_zones ORDER BY price_per_hour ASC LIMIT 3";
              $result = $conn->query($sql);

              $zones = [];

              while ($row = $result->fetch_assoc()) {
                // For each zone, fetch one image (first image only)
                $zone_id = $row['id'];
                $img_sql = "SELECT image_path FROM gaming_zone_images WHERE gaming_zone_id = $zone_id LIMIT 1"; // Changed to turf_id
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

              <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="section-title h2">GAMING ZONES</h2>
                <a href="#" class="see-all-btn" onclick="window.location.href='gaming-zones.php'">See all</a>
              </div>
              <div class="row g-4 align-items-center">

                <?php foreach ($zones as $zone): ?>

                  <div class="col-md-4">
                    <a href="gaming-zone.php?id=<?= urlencode($zone['id']) ?>"
                      style="text-decoration: none; color: inherit;">


                      <div class="card">
                        <img src="../admin/<?= htmlspecialchars($zone['image_path']) ?>" class="card-img-top"
                          alt="Library">
                        <div class="card-body text-center">
                          <h5 class="card-title"><?= htmlspecialchars($zone['zone_name']) ?></h5>
                        </div>
                      </div>
                    </a>
                  </div>
                <?php endforeach; ?>
                <div class="col-md-12 arrow-column" onclick="window.location.href='gaming-zones.php'">
                  <a class="arrow-icon">
                    <i class="fas fa-arrow-circle-right"></i>
                  </a>
                </div>
              </div>
              <!-- <div class="row-separator"></div> -->
            </div>
          </div>
        </div>
      </div>


      <?php include '../layouts/footer.php'; ?>