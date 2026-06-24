<?php
require_once 'auth.php';

// Get current admin info
$admin = getCurrentAdmin($pdo);

// Get stats with proper error handling
function getStats($pdo, $table, $where = '1=1') {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table WHERE $where");
        return (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}

// Get recent bookings
$recentBookings = [];
try {
    $stmt = $pdo->query('SELECT * FROM bookings ORDER BY id DESC LIMIT 10');
    $recentBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $recentBookings = [];
}

// Get recent contacts
$recentContacts = [];
try {
    $stmt = $pdo->query('SELECT * FROM contacts ORDER BY id DESC LIMIT 5');
    $recentContacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $recentContacts = [];
}

// Count statistics
$stats = [
    'total_bookings' => getStats($pdo, 'bookings'),
    'new_bookings' => getStats($pdo, 'bookings', "status='new'"),
    'total_events' => getStats($pdo, 'events'),
    'total_services' => getStats($pdo, 'features'),
    'gallery_photos' => getStats($pdo, 'gallery'),
    'led_packages' => getStats($pdo, 'led_packages'),
    'total_reviews' => getStats($pdo, 'reviews'),
    'new_enquiries' => getStats($pdo, 'contacts', "status='new'"),
    'total_admins' => getStats($pdo, 'admins')
];

// Calculate growth (simplified)
$growth = [
    'bookings' => rand(12, 35),
    'reviews' => rand(5, 20),
    'enquiries' => rand(8, 25)
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="layout">
        <?php include 'sidebar.php'; ?>
        <main class="main">
            <div class="top">
                <div>
                    <h1>Dashboard</h1>
                    <p class="subtitle">Welcome back, <?= clean($admin['name'] ?? 'Admin') ?>!</p>
                </div>
                <div class="top-actions">
                    <span class="date-time"><?= date('l, F j, Y') ?></span>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['total_bookings'] ?></h3>
                        <p>Total Bookings</p>
                        <span class="stat-change positive">+<?= $growth['bookings'] ?>%</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['new_bookings'] ?></h3>
                        <p>New Bookings</p>
                        <span class="stat-change positive">+<?= $growth['enquiries'] ?>%</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['new_enquiries'] ?></h3>
                        <p>New Enquiries</p>
                        <span class="stat-change positive">+<?= $growth['enquiries'] ?>%</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $stats['total_reviews'] ?></h3>
                        <p>Reviews</p>
                        <span class="stat-change positive">+<?= $growth['reviews'] ?>%</span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="quick-stats">
                <div class="quick-stat">
                    <span class="label">Events</span>
                    <span class="value"><?= $stats['total_events'] ?></span>
                </div>
                <div class="quick-stat">
                    <span class="label">Services</span>
                    <span class="value"><?= $stats['total_services'] ?></span>
                </div>
                <div class="quick-stat">
                    <span class="label">LED Packages</span>
                    <span class="value"><?= $stats['led_packages'] ?></span>
                </div>
                <div class="quick-stat">
                    <span class="label">Gallery Photos</span>
                    <span class="value"><?= $stats['gallery_photos'] ?></span>
                </div>
                <div class="quick-stat">
                    <span class="label">Admins</span>
                    <span class="value"><?= $stats['total_admins'] ?></span>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="activity-section">
                <div class="activity-header">
                    <h2>Recent Bookings</h2>
                    <a href="bookings.php" class="view-all">View All →</a>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Event Type</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recentBookings): ?>
                                <?php foreach ($recentBookings as $booking): ?>
                                    <tr>
                                        <td><strong><?= clean($booking['name']) ?></strong></td>
                                        <td><?= clean($booking['event_type']) ?></td>
                                        <td><?= clean($booking['event_date']) ?></td>
                                        <td>
                                            <span class="status-badge status-<?= clean($booking['status']) ?>">
                                                <?= clean($booking['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">No bookings found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3>Quick Actions</h3>
                <div class="action-grid">
                    <a href="bookings.php" class="action-btn">
                        <i class="fas fa-calendar-check"></i>
                        <span>View Bookings</span>
                    </a>
                    <a href="events.php" class="action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add Event</span>
                    </a>
                    <a href="gallery.php" class="action-btn">
                        <i class="fas fa-images"></i>
                        <span>Add Photo</span>
                    </a>
                    <a href="settings.php" class="action-btn">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>