<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <div class="mark">SJ</div>
            <div>SpotOnJalgaon</div>
        </div>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-section">
            <div class="menu-label">MAIN</div>
            <a href="dashboard.php" class="menu-item <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="my-spots.php" class="menu-item <?= $current_page === 'my-spots.php' ? 'active' : '' ?>">
                <i class="fas fa-map-marker-alt"></i>
                <span>My Spots</span>
            </a>
            <a href="add-new-spot.php" class="menu-item <?= $current_page === 'add-new-spot.php' ? 'active' : '' ?>">
                <i class="fas fa-plus-circle"></i>
                <span>Add New Spot</span>
            </a>
            <a href="booking-requests.php"
                class="menu-item <?= $current_page === 'booking-requests.php' ? 'active' : '' ?>">
                <i class="fas fa-calendar-check"></i>
                <span>Booking Requests</span>
                <span class="ml-auto px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800"
                    style="margin-left: auto; font-size: 0.75rem; padding: 2px 8px; border-radius: 999px; background-color: #fef3c7; color: #92400e;">5
                    New</span>
            </a>
        </div>

        <div class="menu-section">
            <div class="menu-label">MANAGEMENT</div>
            <a href="availability-calendar.php"
                class="menu-item <?= $current_page === 'availability-calendar.php' ? 'active' : '' ?>">
                <i class="far fa-calendar-alt"></i>
                <span>Availability Calendar</span>
            </a>
            <a href="earnings-payments.php"
                class="menu-item <?= $current_page === 'earnings-payments.php' ? 'active' : '' ?>">
                <i class="fas fa-wallet"></i>
                <span>Earnings & Payments</span>
            </a>
        </div>

        <div class="menu-section">
            <div class="menu-label">SETTINGS</div>
            <a href="profile-settings.php"
                class="menu-item <?= $current_page === 'profile-settings.php' ? 'active' : '' ?>">
                <i class="fas fa-user-cog"></i>
                <span>Profile Settings</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>