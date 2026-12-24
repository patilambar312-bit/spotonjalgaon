<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Include config/app.php to get $base_url
include_once __DIR__ . '/../config/app.php';
?>
<!-- Footer Styles -->
<style>
    .footer {
        background-color: #2c2c2c;
        color: #fff;
        padding: 40px 0;
        font-family: 'Fredoka', sans-serif;
    }

    .footer-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .footer-column {
        flex: 1;
        min-width: 200px;
        margin-bottom: 20px;
    }

    .footer-column h2 {
        color: #fca311;
        margin-bottom: 20px;
        font-size: 1.5rem;
    }

    .footer-column .slogan {
        color: #ccc;
        font-style: italic;
    }

    .footer-column h3 {
        color: #fff;
        margin-bottom: 20px;
        font-size: 1.2rem;
        border-bottom: 2px solid #7c3848;
        display: inline-block;
        padding-bottom: 5px;
    }

    .footer-column ul {
        list-style: none;
        padding: 0;
    }

    .footer-column ul li {
        margin-bottom: 10px;
    }

    .footer-column ul li a {
        color: #ddd;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-column ul li a:hover {
        color: #fca311;
        padding-left: 5px;
    }

    .divider {
        border: 0;
        height: 1px;
        background: #444;
        margin: 20px 0;
    }

    .footer-bottom {
        text-align: center;
        padding-top: 20px;
        color: #888;
    }

    .social-icons a {
        color: #fff;
        margin: 0 10px;
        font-size: 1.2rem;
        transition: color 0.3s ease;
    }

    .social-icons a:hover {
        color: #fca311;
    }
</style>

<footer class="footer">
    <div class="footer-container">
        <!-- Brand Column -->
        <div class="footer-column">
            <h2>SpotOnJalgaon</h2>
            <p class="slogan">Your gateway to the best spots in town. <br>Book simply, enjoy fully.</p>
        </div>

        <!-- Discover Column -->
        <div class="footer-column">
            <h3>Discover</h3>
            <ul>
                <li><a href="<?= $base_url ?>/includes/libraries.php">Libraries</a></li>
                <li><a href="<?= $base_url ?>/includes/turfs.php">Turfs</a></li>
                <li><a href="<?= $base_url ?>/includes/gaming-zones.php">Gaming Zones</a></li>
                <li><a href="<?= $base_url ?>/includes/marriage-halls.php">Marriage Halls</a></li>
            </ul>
        </div>

        <!-- Quick Links Column -->
        <div class="footer-column">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="<?= $base_url ?>/index.php">Home</a></li>
                <li><a href="#">About Us</a></li>
                <!-- Future: href="<?= $base_url ?>/includes/contact.php" -->
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>

        <!-- For Partners Column -->
        <div class="footer-column">
            <h3>For Partners</h3>
            <ul>
                <?php if (isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'] === true): ?>
                    <li><a href="<?= $base_url ?>/admin/dashboard/dashboard.php">Owner Dashboard</a></li>
                <?php else: ?>
                    <li><a href="<?= $base_url ?>/admin/owner_login/login.php">List Your Spot</a></li>
                    <li><a href="<?= $base_url ?>/admin/owner_login/login.php">Partner Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <hr class="divider" />

    <div class="footer-bottom">
        <div class="social-icons mb-3">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
        <p>&copy; <?= date('Y') ?> SpotOnJalgaon. All rights reserved.</p>
    </div>
</footer>