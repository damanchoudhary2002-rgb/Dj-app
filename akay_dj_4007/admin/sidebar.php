<?php
// Make sure auth is included
if (!function_exists('get_admin_name')) {
    require_once 'auth.php';
}

// Get current page for active state
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h2>🎧 A-kay Admin</h2>
        <div class="admin-info">
            <span class="admin-name"><?= clean(get_admin_name()) ?></span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <a href="bookings.php" class="<?= $currentPage == 'bookings.php' ? 'active' : '' ?>">
            <i class="fas fa-calendar-check"></i> Bookings
        </a>
        <a href="events.php" class="<?= $currentPage == 'events.php' ? 'active' : '' ?>">
            <i class="fas fa-calendar-alt"></i> Events
        </a>
        <a href="features.php" class="<?= $currentPage == 'features.php' ? 'active' : '' ?>">
            <i class="fas fa-music"></i> Services
        </a>
        <a href="gallery.php" class="<?= $currentPage == 'gallery.php' ? 'active' : '' ?>">
            <i class="fas fa-images"></i> Gallery
        </a>
        <a href="led_packages.php" class="<?= $currentPage == 'led_packages.php' ? 'active' : '' ?>">
            <i class="fas fa-tv"></i> LED Wall Packages
        </a>
        <a href="reviews.php" class="<?= $currentPage == 'reviews.php' ? 'active' : '' ?>">
            <i class="fas fa-star"></i> Reviews
        </a>
        <a href="contacts.php" class="<?= $currentPage == 'contacts.php' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Contact Enquiries
        </a>
        <a href="email_templates.php" class="<?= $currentPage == 'email_templates.php' ? 'active' : '' ?>">
            <i class="fas fa-envelope-open-text"></i> Email Templates
        </a>
        <a href="settings.php" class="<?= $currentPage == 'settings.php' ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> Website Settings
        </a>
        <a href="admin_users.php" class="<?= $currentPage == 'admin_users.php' ? 'active' : '' ?>">
            <i class="fas fa-users-cog"></i> Admin Users
        </a>
        <a href="logout.php" class="logout-link">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</aside>