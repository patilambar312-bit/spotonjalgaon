<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Include config/app.php to get $base_url
// Use __DIR__ to ensure correct path resolution regardless of where this file is included from
include_once __DIR__ . '/../config/app.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Use absolute paths with base_url -->
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/allResults.css">

</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-left">
                <a href="<?= $base_url ?>/index.php" class="logo">
                    <img src="<?= $base_url ?>/assets/images/Gemini_Generated_Image_nnw8b4nnw8b4nnw8 (1).png" alt="Logo">
                    <span class="logo-text">Spot<span class="accent">On</span><span class="logo-city">Jalgaon</span></span>
                </a>
            </div>

            <div class="navbar-center">
                <a href="<?= $base_url ?>/includes/turfs.php" class="nav-link">
                    <i class="fas fa-futbol"></i>
                    <span>Turf</span>
                </a>
                <a href="<?= $base_url ?>/includes/libraries.php" class="nav-link">
                    <i class="fas fa-book"></i>
                    <span>Library</span>
                </a>
                <a href="<?= $base_url ?>/includes/marriage-halls.php" class="nav-link">
                    <i class="fas fa-church"></i>
                    <span>Marriage Hall</span>
                </a>
                <a href="<?= $base_url ?>/includes/gaming-zones.php" class="nav-link">
                    <i class="fas fa-gamepad"></i>
                    <span>Gaming Zone</span>
                </a>
            </div>

            <div class="navbar-right">
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <a href="<?= $base_url ?>/admin/super_admin/dashboard.php" class="btn-outline">
                        <i class="fas fa-user-shield"></i>
                        <span>Admin Dashboard</span>
                    </a>
                    <a href="<?= $base_url ?>/login/logout.php" class="btn-outline">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                <?php elseif (isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'] === true): ?>
                    <a href="<?= $base_url ?>/admin/dashboard/dashboard.php" class="btn-primary">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Your Dashboard</span>
                    </a>
                    <a href="<?= $base_url ?>/login/logout.php" class="btn-outline">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                <?php elseif (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
                    <span class="navbar-greeting">Hi, <?= htmlspecialchars($_SESSION['customer_name']) ?></span>
                    <a href="<?= $base_url ?>/login/logout.php" class="btn-outline">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                <?php else: ?>
                    <a href="<?= $base_url ?>/admin/owner_login/login.php" class="btn-primary">
                        <i class="fas fa-building"></i>
                        <span>Your Buisness</span>
                    </a>
                    <a href="<?= $base_url ?>/login/signIn.html" class="btn-outline">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login / SignUp</span>
                    </a>
                <?php endif; ?>
            </div>

            <!-- --------------------MOBILE-------------------------->
            <button class="hamburger" id="menu-btn" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <div class="mobile-menu" id="mobile-menu">
                <a href="<?= $base_url ?>/includes/turfs.php" class="mobile-nav-link">
                    <i class="fas fa-futbol"></i>
                    <span>Turf</span>
                </a>
                <a href="<?= $base_url ?>/includes/libraries.php" class="mobile-nav-link">
                    <i class="fas fa-book"></i>
                    <span>Library</span>
                </a>
                <a href="<?= $base_url ?>/includes/marriage-halls.php" class="mobile-nav-link">
                    <i class="fas fa-church"></i>
                    <span>Marriage Hall</span>
                </a>
                <a href="<?= $base_url ?>/includes/gaming-zones.php" class="mobile-nav-link">
                    <i class="fas fa-gamepad"></i>
                    <span>Gaming Zone</span>
                </a>
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <a href="<?= $base_url ?>/admin/super_admin/dashboard.php" class="btn-outline">
                        <i class="fas fa-user-shield"></i>
                        <span>Admin Dashboard</span>
                    </a>
                    <a href="<?= $base_url ?>/login/logout.php" class="btn-outline">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                <?php elseif (isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'] === true): ?>
                    <a href="<?= $base_url ?>/admin/dashboard/dashboard.php" class="btn-primary">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Owner Dashboard</span>
                    </a>
                    <a href="<?= $base_url ?>/login/logout.php" class="btn-outline">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                <?php elseif (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
                    <a href="#" class="mobile-nav-link">
                        <i class="fas fa-user"></i>
                        <span>Hi, <?= htmlspecialchars($_SESSION['customer_name']) ?></span>
                    </a>
                    <a href="<?= $base_url ?>/login/logout.php" class="btn-outline">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                <?php else: ?>
                    <a href="<?= $base_url ?>/admin/owner_login/login.php" class="btn-primary">
                        <i class="fas fa-building"></i>
                        <span>Add Your Listing</span>
                    </a>
                    <a href="<?= $base_url ?>/login/signIn.html" class="btn-outline">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <script>
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
            menuBtn.classList.toggle('open');
            if (menuBtn.classList.contains('open')) {
                menuBtn.querySelectorAll('span')[0].style.transform = 'translateY(6px) rotate(45deg)';
                menuBtn.querySelectorAll('span')[1].style.opacity = '0';
                menuBtn.querySelectorAll('span')[2].style.transform = 'translateY(-6px) rotate(-45deg)';
            } else {
                menuBtn.querySelectorAll('span')[0].style.transform = '';
                menuBtn.querySelectorAll('span')[1].style.opacity = '1';
                menuBtn.querySelectorAll('span')[2].style.transform = '';
            }
        });
    </script>