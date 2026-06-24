<?php
require_once 'auth.php';

// Fetch settings
$settings = [];
$stmt = $pdo->query('SELECT * FROM website_settings');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settingKeys = ['site_name', 'tagline', 'phone', 'email', 'address', 
                    'hero_title', 'hero_text', 'starting_price', 
                    'facebook', 'instagram', 'youtube', 'meta_description'];
    
    foreach ($settingKeys as $key) {
        $value = trim($_POST[$key] ?? '');
        $stmt = $pdo->prepare('INSERT INTO website_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?');
        $stmt->execute([$key, $value, $value]);
    }
    $message = 'Settings updated successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Settings</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="layout">
        <?php include 'sidebar.php'; ?>
        <main class="main">
            <div class="top">
                <div>
                    <h1>Website Settings</h1>
                    <p class="subtitle">Manage your website configuration</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?= clean($message) ?></div>
            <?php endif; ?>

            <form method="POST" class="settings-form">
                <!-- General Settings -->
                <div class="settings-section">
                    <h2><i class="fas fa-globe"></i> General Settings</h2>
                    
                    <div class="form-group">
                        <label for="site_name">Site Name *</label>
                        <input type="text" id="site_name" name="site_name" 
                               value="<?= clean($settings['site_name'] ?? 'A-kay DJ 4007') ?>" 
                               class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tagline">Tagline</label>
                        <input type="text" id="tagline" name="tagline" 
                               value="<?= clean($settings['tagline'] ?? 'Premium Entertainment Solutions') ?>" 
                               class="form-control">
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="settings-section">
                    <h2><i class="fas fa-address-book"></i> Contact Information</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?= clean($settings['phone'] ?? '+91 98765 43210') ?>" 
                                   class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" 
                                   value="<?= clean($settings['email'] ?? 'info@akaydj.com') ?>" 
                                   class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address *</label>
                        <input type="text" id="address" name="address" 
                               value="<?= clean($settings['address'] ?? 'Mumbai, India') ?>" 
                               class="form-control" required>
                    </div>
                </div>

                <!-- Hero Section -->
                <div class="settings-section">
                    <h2><i class="fas fa-home"></i> Hero Section</h2>
                    
                    <div class="form-group">
                        <label for="hero_title">Hero Title *</label>
                        <input type="text" id="hero_title" name="hero_title" 
                               value="<?= clean($settings['hero_title'] ?? 'A-kay DJ 4007') ?>" 
                               class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="hero_text">Hero Description *</label>
                        <textarea id="hero_text" name="hero_text" rows="4" class="form-control" required><?= clean($settings['hero_text'] ?? 'Professional DJ, LED wall, sound, lighting, stage effects and complete event setup for weddings, clubs, birthdays, private parties and corporate events.') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="starting_price">Starting Price *</label>
                        <input type="text" id="starting_price" name="starting_price" 
                               value="<?= clean($settings['starting_price'] ?? '₹25,000') ?>" 
                               class="form-control" required>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="settings-section">
                    <h2><i class="fas fa-share-alt"></i> Social Media Links</h2>
                    
                    <div class="form-group">
                        <label for="facebook"><i class="fab fa-facebook"></i> Facebook</label>
                        <input type="url" id="facebook" name="facebook" 
                               value="<?= clean($settings['facebook'] ?? '') ?>" 
                               class="form-control" placeholder="https://facebook.com/yourpage">
                    </div>
                    
                    <div class="form-group">
                        <label for="instagram"><i class="fab fa-instagram"></i> Instagram</label>
                        <input type="url" id="instagram" name="instagram" 
                               value="<?= clean($settings['instagram'] ?? '') ?>" 
                               class="form-control" placeholder="https://instagram.com/yourpage">
                    </div>
                    
                    <div class="form-group">
                        <label for="youtube"><i class="fab fa-youtube"></i> YouTube</label>
                        <input type="url" id="youtube" name="youtube" 
                               value="<?= clean($settings['youtube'] ?? '') ?>" 
                               class="form-control" placeholder="https://youtube.com/yourchannel">
                    </div>
                </div>

                <!-- SEO Settings -->
                <div class="settings-section">
                    <h2><i class="fas fa-search"></i> SEO Settings</h2>
                    
                    <div class="form-group">
                        <label for="meta_description">Meta Description</label>
                        <textarea id="meta_description" name="meta_description" rows="3" class="form-control" placeholder="Brief description for search engines"><?= clean($settings['meta_description'] ?? '') ?></textarea>
                        <small>Recommended length: 150-160 characters</small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save All Settings
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>