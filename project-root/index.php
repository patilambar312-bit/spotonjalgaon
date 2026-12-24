<?php include "layouts/navbar.php"; ?>

<div class="index">

    <section class="hero">
        <div class="search-box">
            <h1 class="search-title">Find & Book the Best Spots in Jalgaon</h1>
            <p class="search-subtitle">Discover and book turfs, libraries, marriage halls and gaming zones in seconds.</p>
            <form class="search-bar">
                <div class="search-section search-input-section">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" name="search-query" placeholder="Search spots or areas">
                </div>

                <div class="separator"></div>

                <div class="search-section">
                    <i class="fa-solid fa-layer-group search-select-icon"></i>
                    <select id="spotType" name="spot-type" required>
                        <option value="">Select Category</option>
                        <option value="includes/turfs.php">Turf</option>
                        <option value="includes/libraries.php">Library</option>
                        <option value="includes/marriage-halls.php">Marriage Hall</option>
                        <option value="includes/gaming-zones.php">Gaming Zone</option>
                    </select>
                </div>

                <button type="button" class="search-btn" onclick="goToResults()">
                    <span>Search</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </section>

    <!-- Category Cards -->
    <section class="category-cards-section">
        <div class="category-cards-wrapper">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-start">
                    <div class="why-choose-badge">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Plan your perfect time out</span>
                    </div>
                    <h2 class="why-choose-title">Browse by popular categories</h2>
                </div>
            </div>

            <div class="category-cards-grid">
                <div class="category-card">
                    <div class="category-icon-circle">
                        <i class="fa-solid fa-futbol"></i>
                    </div>
                    <h3 class="category-title">Turf</h3>
                    <p class="category-description">Well-maintained football & cricket turfs with lights and locker rooms.</p>
                    <div class="category-footer">
                        <span>Perfect for matches & practice</span>
                        <a href="includes/turfs.php" class="category-explore-btn">
                            Explore
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="category-card">
                    <div class="category-icon-circle">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <h3 class="category-title">Library</h3>
                    <p class="category-description">Quiet reading spaces, Wi‑Fi, and comfortable seating for long study hours.</p>
                    <div class="category-footer">
                        <span>Focus without distractions</span>
                        <a href="includes/libraries.php" class="category-explore-btn">
                            Explore
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="category-card">
                    <div class="category-icon-circle">
                        <i class="fa-solid fa-champagne-glasses"></i>
                    </div>
                    <h3 class="category-title">Marriage Hall</h3>
                    <p class="category-description">Spacious venues for weddings, receptions, and special celebrations.</p>
                    <div class="category-footer">
                        <span>For your big occasions</span>
                        <a href="includes/marriage-halls.php" class="category-explore-btn">
                            Explore
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="category-card">
                    <div class="category-icon-circle">
                        <i class="fa-solid fa-gamepad"></i>
                    </div>
                    <h3 class="category-title">Gaming Zone</h3>
                    <p class="category-description">Modern gaming arenas with consoles, PCs, and fun multiplayer setups.</p>
                    <div class="category-footer">
                        <span>Hangout & have fun</span>
                        <a href="includes/gaming-zones.php" class="category-explore-btn">
                            Explore
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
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
            color: #0f172a;
            letter-spacing: 1rem;
            display: flex;
            justify-content: center;
        }
    </style>



    <?php include 'config/db.php'; ?>

    <!-- Cards Section -->
    <div class="venue-showcase-component" style="background: #fcf9f5;">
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
                <div>

                    <!-- LIBRARY -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="section-title h2">LIBRARY</h2>
                        <a href="#" class="see-all-btn" onclick="window.location.href='includes/libraries.php'">See
                            all</a>
                    </div>
                    <div class="row g-4 align-items-center">

                        <?php foreach ($libraries as $library): ?>

                            <div class="col-md-4">

                                <a href="includes/library.php?id=<?= urlencode($library['id']) ?>"
                                    style="text-decoration: none; color: inherit;">

                                    <div class="card spot-card">
                                        <img src="admin/<?= htmlspecialchars($library['image_path']) ?>"
                                            class="card-img-top" alt="Library">
                                        <div class="card-body text-center">
                                            <h5 class="card-title"><?= htmlspecialchars($library['library_name']) ?></h5>
                                            <div class="spot-meta">
                                                <?php if (!empty($library['location'])): ?>
                                                    <span><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($library['location']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!empty($library['price_per_hour'])): ?>
                                                <div class="spot-price">
                                                    <span>From</span> ₹<?= htmlspecialchars($library['price_per_hour']) ?> / hour
                                                </div>
                                            <?php endif; ?>
                                            <?php if (!empty($library['rating'])): ?>
                                                <div class="spot-rating">
                                                    <i class="fa-solid fa-star"></i>
                                                    <span><?= htmlspecialchars($library['rating']) ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <div class="spot-actions">
                                                <div class="view-details-pill">
                                                    <span>View details</span>
                                                    <i class="fa-solid fa-arrow-right"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>

                        <div class="col-md-12 arrow-column" onclick="window.location.href='includes/libraries.php'">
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
                        <a href="#" class="see-all-btn" onclick="window.location.href='includes/turfs.php'">See all</a>
                    </div>

                    <div class="row g-4 align-items-center">

                        <?php foreach ($turfs as $turf): ?>

                            <div class="col-md-4">
                                <a href="includes/turf.php?id=<?= urlencode($turf['id']) ?>"
                                    style="text-decoration: none; color: inherit;">

                                    <div class="card spot-card">
                                        <img src="admin/<?= htmlspecialchars($turf['image_path']) ?>" class="card-img-top"
                                            alt="Turf">
                                        <div class="card-body text-center">
                                            <h5 class="card-title"><?= htmlspecialchars($turf['turf_name']) ?></h5>
                                            <div class="spot-meta">
                                                <?php if (!empty($turf['location'])): ?>
                                                    <span><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($turf['location']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!empty($turf['price_per_hour'])): ?>
                                                <div class="spot-price">
                                                    <span>From</span> ₹<?= htmlspecialchars($turf['price_per_hour']) ?> / hour
                                                </div>
                                            <?php endif; ?>
                                            <?php if (!empty($turf['rating'])): ?>
                                                <div class="spot-rating">
                                                    <i class="fa-solid fa-star"></i>
                                                    <span><?= htmlspecialchars($turf['rating']) ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <div class="spot-actions">
                                                <div class="view-details-pill">
                                                    <span>View details</span>
                                                    <i class="fa-solid fa-arrow-right"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>

                        <div class="col-md-12 arrow-column" onclick="window.location.href='includes/turfs.php'">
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
                            <a href="#" class="see-all-btn"
                                onclick="window.location.href='includes/marriage-halls.php'">See all</a>
                        </div>
                        <div class="row g-4 align-items-center">
                            <?php foreach ($halls as $hall): ?>

                                <div class="col-md-4">
                                    <a href="includes/marriage-hall.php?id=<?= urlencode($hall['id']) ?>"
                                        style="text-decoration: none; color: inherit;">

                                        <div class="card spot-card">
                                            <img src="admin/<?= htmlspecialchars($hall['image_path']) ?>"
                                                class="card-img-top" alt="Marriage Hall">
                                            <div class="card-body text-center">
                                                <h5 class="card-title"><?= htmlspecialchars($hall['hall_name']) ?></h5>
                                                <div class="spot-meta">
                                                    <?php if (!empty($hall['location'])): ?>
                                                        <span><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($hall['location']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if (!empty($hall['price'])): ?>
                                                    <div class="spot-price">
                                                        <span>From</span> ₹<?= htmlspecialchars($hall['price']) ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($hall['rating'])): ?>
                                                    <div class="spot-rating">
                                                        <i class="fa-solid fa-star"></i>
                                                        <span><?= htmlspecialchars($hall['rating']) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="spot-actions">
                                                    <div class="view-details-pill">
                                                        <span>View details</span>
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>

                            <div class="col-md-12 arrow-column"
                                onclick="window.location.href='includes/marriage-halls.php'">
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
                                <a href="#" class="see-all-btn"
                                    onclick="window.location.href='includes/gaming-zones.php'">See all</a>
                            </div>
                            <div class="row g-4 align-items-center">

                                <?php foreach ($zones as $zone): ?>

                                    <div class="col-md-4">
                                        <a href="includes/gaming-zone.php?id=<?= urlencode($zone['id']) ?>"
                                            style="text-decoration: none; color: inherit;">


                                            <div class="card spot-card">
                                                <img src="admin/<?= htmlspecialchars($zone['image_path']) ?>"
                                                    class="card-img-top" alt="Gaming Zone">
                                                <div class="card-body text-center">
                                                    <h5 class="card-title"><?= htmlspecialchars($zone['zone_name']) ?></h5>
                                                    <div class="spot-meta">
                                                        <?php if (!empty($zone['location'])): ?>
                                                            <span><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($zone['location']) ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if (!empty($zone['price_per_hour'])): ?>
                                                        <div class="spot-price">
                                                            <span>From</span> ₹<?= htmlspecialchars($zone['price_per_hour']) ?> / hour
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($zone['rating'])): ?>
                                                        <div class="spot-rating">
                                                            <i class="fa-solid fa-star"></i>
                                                            <span><?= htmlspecialchars($zone['rating']) ?></span>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="spot-actions">
                                                        <div class="view-details-pill">
                                                            <span>View details</span>
                                                            <i class="fa-solid fa-arrow-right"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                                <div class="col-md-12 arrow-column"
                                    onclick="window.location.href='includes/gaming-zones.php'">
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
    </div>
    </div>

    <!-- Why Choose Us -->
    <section class="why-choose-section">
        <div class="why-choose-wrapper">
            <div class="why-choose-badge">
                <i class="fa-solid fa-sparkles"></i>
                <span>Why choose SpotOnJalgaon</span>
            </div>
            <h2 class="why-choose-title">Everything you need in one place</h2>
            <p class="why-choose-subtitle">
                Discover verified venues across Jalgaon with smooth booking, clear pricing, and categories that fit every plan.
            </p>

            <div class="why-choose-grid">
                <div class="why-card">
                    <div class="why-icon-circle">
                        <i class="fa-solid fa-badge-check"></i>
                    </div>
                    <h3 class="why-title">Verified Spots</h3>
                    <p class="why-text">Listings are checked so you can book with confidence and avoid unpleasant surprises.</p>
                </div>

                <div class="why-card">
                    <div class="why-icon-circle">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h3 class="why-title">Easy Booking</h3>
                    <p class="why-text">Simple flows that help you reserve your spot in just a few clicks.</p>
                </div>

                <div class="why-card">
                    <div class="why-icon-circle">
                        <i class="fa-solid fa-grid-2"></i>
                    </div>
                    <h3 class="why-title">Multiple Categories</h3>
                    <p class="why-text">From study to sports to celebrations, pick the category that fits your occasion.</p>
                </div>

                <div class="why-card">
                    <div class="why-icon-circle">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h3 class="why-title">Trusted Locations</h3>
                    <p class="why-text">Spots across popular and convenient areas in Jalgaon for easy access.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'layouts/footer.php'; ?> 