<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Fetch data with error handling
try {
    $events = $pdo->query("SELECT * FROM events WHERE status='active' ORDER BY event_date ASC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
    $features = $pdo->query("SELECT * FROM features ORDER BY id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
    $photos = $pdo->query("SELECT * FROM gallery WHERE status='active' ORDER BY id DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
    $ledPackages = $pdo->query("SELECT * FROM led_packages WHERE status='active' ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
    $reviews = $pdo->query("SELECT * FROM reviews WHERE status='active' ORDER BY id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
    $testimonials = $pdo->query("SELECT * FROM reviews WHERE status='active' AND rating >= 4 ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $events = $features = $photos = $ledPackages = $reviews = $testimonials = [];
}

// Settings with defaults
$siteName = setting($pdo, 'site_name', 'A-kay DJ Links');
$heroTitle = setting($pdo, 'hero_title', 'A-kay DJ Links');
$heroText = setting($pdo, 'hero_text', 'Professional DJ, LED wall, sound, lighting, stage effects and complete event setup for weddings, clubs, birthdays, private parties and corporate events.');
$price = setting($pdo, 'starting_price', '₹25,000');
$tagline = setting($pdo, 'tagline', 'Premium Entertainment Solutions');
$phone = setting($pdo, 'phone', '+91 98765 43210');
$email = setting($pdo, 'email', 'info@akaydjlinks.com');
$address = setting($pdo, 'address', 'Mumbai, India');
$social_instagram = setting($pdo, 'instagram', '#');
$social_facebook = setting($pdo, 'facebook', '#');
$social_youtube = setting($pdo, 'youtube', '#');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= clean($siteName) ?> | DJ & LED Wall Booking</title>
    <meta name="description" content="<?= clean($heroText) ?>">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/enhancements.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Slick Slider -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
</head>
<body>

<!-- ===== WHATSAPP FLOATING BUTTON ===== -->
<a href="https://wa.me/919876543210?text=Hi!%20I%20want%20to%20book%20DJ%20services" 
   class="whatsapp-float" target="_blank" rel="noopener">
    <i class="fab fa-whatsapp"></i>
    <span class="whatsapp-tooltip">Chat with us!</span>
</a>

<!-- ===== NAVBAR ===== -->
<header class="navbar" id="navbar">
    <div class="container nav-inner">
        <a href="#" class="logo">
            <i class="fas fa-headphones-alt"></i>
            <span><?= clean($siteName) ?></span>
        </a>
        
        <button class="menu-btn" id="menuBtn" aria-label="Toggle menu">
            <i class="fas fa-bars"></i>
        </button>
        
        <nav class="nav-links" id="navLinks">
            <a href="#services">Services</a>
            <a href="#led-wall">LED Wall</a>
            <a href="#events">Events</a>
            <a href="#gallery">Gallery</a>
            <a href="#reviews">Reviews</a>
            <a href="#booking" class="nav-cta">Book Now</a>
        </nav>
    </div>
</header>

<!-- ===== HERO SECTION ===== -->
<section class="hero" id="hero">
    <div class="hero-bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>
    
    <div class="container hero-grid">
        <div class="hero-left" data-aos="fade-right" data-aos-duration="800">
            <span class="badge">
                <i class="fas fa-certificate"></i> 
                <?= clean($tagline) ?>
            </span>
            <h1><?= clean($heroTitle) ?></h1>
            <p><?= clean($heroText) ?></p>
            
            <div class="hero-stats">
                <div class="stat-item" data-count="400">
                    <span class="stat-number">0</span>
                    <span class="stat-label">Events</span>
                </div>
                <div class="stat-item" data-count="4.9">
                    <span class="stat-number">0</span>
                    <span class="stat-label">Rating</span>
                </div>
                <div class="stat-item" data-count="50">
                    <span class="stat-number">0</span>
                    <span class="stat-label">LED Walls</span>
                </div>
            </div>
            
            <div class="hero-actions">
                <a href="#booking" class="btn btn-primary pulse">
                    <i class="fas fa-calendar-check"></i> Book Now
                </a>
                <a href="#led-wall" class="btn btn-outline">
                    <i class="fas fa-play-circle"></i> View LED Wall
                </a>
            </div>
        </div>
        
        <div class="hero-right" data-aos="fade-left" data-aos-duration="800">
            <div class="hero-image-wrapper">
                <div class="hero-image">
                    <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=80" alt="DJ Performance">
                </div>
                <div class="floating-card card-1">
                    <i class="fas fa-music"></i>
                    <span>Live Mixing</span>
                </div>
                <div class="floating-card card-2">
                    <i class="fas fa-tv"></i>
                    <span>LED Wall</span>
                </div>
                <div class="floating-card card-3">
                    <i class="fas fa-lightbulb"></i>
                    <span>Stage Effects</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== VENDOR CARD ===== -->
<section class="section vendor-section">
    <div class="container">
        <div class="vendor-card" data-aos="fade-up" data-aos-duration="600">
            <div class="vendor-img">
                <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=400&q=80" alt="<?= clean($siteName) ?>">
            </div>
            <div class="vendor-info">
                <h2><?= clean($siteName) ?></h2>
                <p class="location">
                    <i class="fas fa-map-marker-alt"></i> 
                    <?= clean($address) ?>
                </p>
                <p><?= clean($heroText) ?></p>
                <div class="vendor-meta">
                    <span><i class="fas fa-star"></i> 4.9 Rating</span>
                    <span><i class="fas fa-calendar-alt"></i> 400+ Events</span>
                    <span><i class="fas fa-tv"></i> LED Wall Setup</span>
                    <span><i class="fas fa-cog"></i> Full Event Setup</span>
                </div>
                <div class="vendor-social">
                    <a href="<?= clean($social_facebook) ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= clean($social_instagram) ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="<?= clean($social_youtube) ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', clean($phone)) ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="price-box">
                <p>Starting From</p>
                <h3><?= clean($price) ?></h3>
                <a href="#booking" class="btn btn-primary">
                    <i class="fas fa-check-circle"></i> Check Availability
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="section light" id="services">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="section-tag">What We Offer</span>
            <h2>DJ & Event Services</h2>
            <p>Complete entertainment packages for every event.</p>
        </div>
        
        <div class="grid services-grid">
            <?php 
            $serviceIndex = 0;
            $serviceIcons = ['ring', 'tv', 'layer-group', 'birthday-cake', 'building', 'lightbulb'];
            if($features): 
                foreach($features as $f): 
            ?>
                <div class="card service-card" data-aos="fade-up" data-aos-delay="<?= $serviceIndex * 100 ?>">
                    <div class="card-icon">
                        <i class="fas fa-<?= $serviceIcons[$serviceIndex % count($serviceIcons)] ?>"></i>
                    </div>
                    <h3><?= clean($f['title']) ?></h3>
                    <p><?= clean($f['description']) ?></p>
                    <?php if(!empty($f['price'])): ?>
                        <span class="card-price"><?= clean($f['price']) ?></span>
                    <?php endif; ?>
                    <a href="#booking" class="service-link">Book Now →</a>
                </div>
            <?php 
                $serviceIndex++;
                endforeach; 
            else: 
            ?>
                <div class="card service-card">
                    <div class="card-icon"><i class="fas fa-ring"></i></div>
                    <h3>Wedding DJ</h3>
                    <p>Couple entry, sangeet, dance floor setup, wedding playlist and premium lighting.</p>
                    <a href="#booking" class="service-link">Book Now →</a>
                </div>
                <div class="card service-card">
                    <div class="card-icon"><i class="fas fa-tv"></i></div>
                    <h3>LED Wall Booking</h3>
                    <p>High-quality LED wall setup for weddings, concerts, parties, stage shows and brand events.</p>
                    <a href="#booking" class="service-link">Book Now →</a>
                </div>
                <div class="card service-card">
                    <div class="card-icon"><i class="fas fa-layer-group"></i></div>
                    <h3>DJ + LED Wall Package</h3>
                    <p>Complete package with DJ, LED wall, sound, lighting, stage effects and event production support.</p>
                    <a href="#booking" class="service-link">Book Now →</a>
                </div>
                <div class="card service-card">
                    <div class="card-icon"><i class="fas fa-birthday-cake"></i></div>
                    <h3>Birthday Parties</h3>
                    <p>Custom playlists, interactive games, and high-energy entertainment for all ages.</p>
                    <a href="#booking" class="service-link">Book Now →</a>
                </div>
                <div class="card service-card">
                    <div class="card-icon"><i class="fas fa-building"></i></div>
                    <h3>Corporate Events</h3>
                    <p>Professional audio-visual setup, keynote support, and entertainment for corporate gatherings.</p>
                    <a href="#booking" class="service-link">Book Now →</a>
                </div>
                <div class="card service-card">
                    <div class="card-icon"><i class="fas fa-lightbulb"></i></div>
                    <h3>Stage Effects</h3>
                    <p>CO2 jets, sparklers, fog machines, and custom lighting design for spectacular shows.</p>
                    <a href="#booking" class="service-link">Book Now →</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== LED WALL ===== -->
<section class="section led-section" id="led-wall">
    <div class="container">
        <div class="section-title white-title" data-aos="fade-up">
            <span class="section-tag">Visual Experience</span>
            <h2>LED Wall Packages</h2>
            <p>Professional LED screen with complete DJ and stage setup.</p>
        </div>
        
        <div class="grid led-grid">
            <?php 
            $ledIndex = 0;
            if($ledPackages): 
                foreach($ledPackages as $p): 
            ?>
                <div class="card led-card" data-aos="flip-up" data-aos-delay="<?= $ledIndex * 100 ?>">
                    <div class="led-card-header">
                        <i class="fas fa-tv"></i>
                        <h3><?= clean($p['title']) ?></h3>
                    </div>
                    <div class="led-price">
                        <span><?= clean($p['price']) ?></span>
                    </div>
                    <p><?= clean($p['description']) ?></p>
                    <ul class="led-features">
                        <?php 
                        $featuresList = explode(',', $p['features'] ?? 'HD Display,Full Setup,Professional Support');
                        foreach($featuresList as $feature): 
                        ?>
                            <li><i class="fas fa-check-circle"></i> <?= trim($feature) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="#booking" class="btn btn-outline btn-small">Enquire Now</a>
                </div>
            <?php 
                $ledIndex++;
                endforeach; 
            else: 
            ?>
                <div class="card led-card">
                    <div class="led-card-header">
                        <i class="fas fa-tv"></i>
                        <h3>LED Wall Basic</h3>
                    </div>
                    <div class="led-price"><span>Custom Price</span></div>
                    <p>LED wall screen setup for small events and birthdays.</p>
                    <ul class="led-features">
                        <li><i class="fas fa-check-circle"></i> 10x10 ft Display</li>
                        <li><i class="fas fa-check-circle"></i> HD Resolution</li>
                        <li><i class="fas fa-check-circle"></i> Basic Setup</li>
                    </ul>
                    <a href="#booking" class="btn btn-outline btn-small">Enquire Now</a>
                </div>
                <div class="card led-card">
                    <div class="led-card-header">
                        <i class="fas fa-tv"></i>
                        <h3>DJ + LED Wall</h3>
                    </div>
                    <div class="led-price"><span>Custom Price</span></div>
                    <p>DJ console, LED wall, sound and lighting package.</p>
                    <ul class="led-features">
                        <li><i class="fas fa-check-circle"></i> 15x15 ft Display</li>
                        <li><i class="fas fa-check-circle"></i> Full DJ Setup</li>
                        <li><i class="fas fa-check-circle"></i> Lighting Package</li>
                    </ul>
                    <a href="#booking" class="btn btn-outline btn-small">Enquire Now</a>
                </div>
                <div class="card led-card">
                    <div class="led-card-header">
                        <i class="fas fa-tv"></i>
                        <h3>Full Event Setup</h3>
                    </div>
                    <div class="led-price"><span>Custom Price</span></div>
                    <p>Complete stage, LED wall, DJ, sound, lights and effects.</p>
                    <ul class="led-features">
                        <li><i class="fas fa-check-circle"></i> 20x20 ft Display</li>
                        <li><i class="fas fa-check-circle"></i> Complete Production</li>
                        <li><i class="fas fa-check-circle"></i> Stage Effects</li>
                    </ul>
                    <a href="#booking" class="btn btn-outline btn-small">Enquire Now</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== EVENTS ===== -->
<section class="section" id="events">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="section-tag">Schedule</span>
            <h2>Upcoming Events</h2>
            <p>Latest shows and booking schedule.</p>
        </div>
        
        <div class="grid events-grid">
            <?php 
            $eventIndex = 0;
            if($events): 
                foreach($events as $e): 
            ?>
                <div class="card event-card" data-aos="fade-up" data-aos-delay="<?= $eventIndex * 100 ?>">
                    <div class="event-date">
                        <span class="day"><?= date('d', strtotime($e['event_date'])) ?></span>
                        <span class="month"><?= date('M', strtotime($e['event_date'])) ?></span>
                    </div>
                    <div class="event-content">
                        <h3><?= clean($e['title']) ?></h3>
                        <p class="event-location">
                            <i class="fas fa-map-marker-alt"></i> <?= clean($e['location']) ?>
                        </p>
                        <p><?= clean($e['description']) ?></p>
                        <?php if(!empty($e['time'])): ?>
                            <span class="event-time">
                                <i class="far fa-clock"></i> <?= clean($e['time']) ?>
                            </span>
                        <?php endif; ?>
                        <a href="#booking" class="event-book">Book Now →</a>
                    </div>
                </div>
            <?php 
                $eventIndex++;
                endforeach; 
            else: 
            ?>
                <div class="card event-card">
                    <div class="event-date">
                        <span class="day">--</span>
                        <span class="month">---</span>
                    </div>
                    <div class="event-content">
                        <h3>No events added yet</h3>
                        <p>Admin can add upcoming events from dashboard.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== GALLERY ===== -->
<section class="section light" id="gallery">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="section-tag">Moments</span>
            <h2>Photo Gallery</h2>
            <p>DJ setup, LED wall, lighting and event moments.</p>
        </div>
        
        <div class="gallery-grid">
            <?php 
            $photoIndex = 0;
            if($photos): 
                foreach($photos as $photo): 
            ?>
                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="<?= $photoIndex * 80 ?>">
                    <img src="<?= clean($photo['image']) ?>" alt="<?= clean($photo['title'] ?: 'Gallery Image') ?>" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus"></i>
                        <span><?= clean($photo['title'] ?: 'Event Moment') ?></span>
                    </div>
                </div>
            <?php 
                $photoIndex++;
                endforeach; 
            else: 
            ?>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=700&q=80" alt="Gallery" loading="lazy"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=700&q=80" alt="Gallery" loading="lazy"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=700&q=80" alt="Gallery" loading="lazy"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b?auto=format&fit=crop&w=700&q=80" alt="Gallery" loading="lazy"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=700&q=80" alt="Gallery" loading="lazy"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=700&q=80" alt="Gallery" loading="lazy"></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== REVIEWS ===== -->
<section class="section" id="reviews">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="section-tag">Testimonials</span>
            <h2>Client Reviews</h2>
            <p>What clients say about <?= clean($siteName) ?>.</p>
        </div>
        
        <div class="reviews-slider" data-aos="fade-up">
            <?php 
            $reviewIndex = 0;
            if($reviews): 
                foreach($reviews as $r): 
            ?>
                <div class="review-slide">
                    <div class="card review-card">
                        <div class="review-rating">
                            <?= str_repeat('<i class="fas fa-star"></i>', max(1, min(5, (int)$r['rating']))) ?>
                            <?= str_repeat('<i class="far fa-star"></i>', max(0, 5 - (int)$r['rating'])) ?>
                        </div>
                        <p class="review-text">"<?= clean($r['review']) ?>"</p>
                        <div class="review-author">
                            <strong>- <?= clean($r['client_name']) ?></strong>
                            <?php if(!empty($r['event_type'])): ?>
                                <span><?= clean($r['event_type']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php 
                $reviewIndex++;
                endforeach; 
            else: 
            ?>
                <div class="review-slide">
                    <div class="card review-card">
                        <div class="review-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="review-text">"Best DJ experience. Music, LED wall and lighting were perfect for our wedding."</p>
                        <div class="review-author"><strong>- Wedding Client</strong></div>
                    </div>
                </div>
                <div class="review-slide">
                    <div class="card review-card">
                        <div class="review-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="review-text">"Very professional full setup and amazing energy throughout the party."</p>
                        <div class="review-author"><strong>- Birthday Event</strong></div>
                    </div>
                </div>
                <div class="review-slide">
                    <div class="card review-card">
                        <div class="review-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="review-text">"The LED wall and DJ setup made our event look premium."</p>
                        <div class="review-author"><strong>- Corporate Event</strong></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== BOOKING ===== -->
<section class="section light" id="booking">
    <div class="container contact-grid">
        <div class="contact-info" data-aos="fade-right" data-aos-duration="600">
            <span class="section-tag">Get In Touch</span>
            <h2>Send Booking Enquiry</h2>
            <p>Share your event details and we will contact you with availability and pricing.</p>
            
            <div class="contact-points">
                <div class="contact-point">
                    <i class="fas fa-check-circle"></i>
                    <span>DJ booking for all events</span>
                </div>
                <div class="contact-point">
                    <i class="fas fa-check-circle"></i>
                    <span>LED wall booking with full setup</span>
                </div>
                <div class="contact-point">
                    <i class="fas fa-check-circle"></i>
                    <span>Sound, lighting and stage effects</span>
                </div>
                <div class="contact-point">
                    <i class="fas fa-check-circle"></i>
                    <span>Wedding, club and corporate packages</span>
                </div>
            </div>
            
            <div class="contact-details">
                <div class="contact-detail">
                    <i class="fas fa-phone"></i>
                    <span><a href="tel:<?= clean($phone) ?>"><?= clean($phone) ?></a></span>
                </div>
                <div class="contact-detail">
                    <i class="fas fa-envelope"></i>
                    <span><a href="mailto:<?= clean($email) ?>"><?= clean($email) ?></a></span>
                </div>
                <div class="contact-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?= clean($address) ?></span>
                </div>
            </div>
        </div>
        
        <form class="booking-card" action="submit_booking.php" method="POST" data-aos="fade-left" data-aos-duration="600">
            <h3>Book Your Event</h3>
            
            <div class="form-group">
                <input type="text" name="name" placeholder="Your Full Name" required>
                <i class="fas fa-user"></i>
            </div>
            
            <div class="form-group">
                <input type="email" name="email" placeholder="Email Address" required>
                <i class="fas fa-envelope"></i>
            </div>
            
            <div class="form-group">
                <input type="tel" name="phone" placeholder="Phone Number" required>
                <i class="fas fa-phone"></i>
            </div>
            
            <div class="form-group">
                <select name="event_type" required>
                    <option value="">Select Service</option>
                    <option value="wedding">Wedding DJ</option>
                    <option value="birthday">Birthday DJ</option>
                    <option value="club">Club Party</option>
                    <option value="corporate">Corporate Event</option>
                    <option value="led_wall">LED Wall Setup</option>
                    <option value="full_dj">Full DJ Setup</option>
                    <option value="dj_led">DJ + LED Wall Package</option>
                </select>
                <i class="fas fa-list"></i>
            </div>
            
            <div class="form-group">
                <input type="date" name="event_date" required>
                <i class="fas fa-calendar-alt"></i>
            </div>
            
            <div class="form-group">
                <input type="text" name="event_location" placeholder="Event Location">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            
            <div class="form-group">
                <textarea name="message" placeholder="Tell us about your event (guest count, special requests, etc.)" rows="4"></textarea>
                <i class="fas fa-comment"></i>
            </div>
            
            <button type="submit" class="btn btn-primary full">
                <i class="fas fa-paper-plane"></i> Submit Booking Enquiry
            </button>
        </form>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <h3><i class="fas fa-headphones-alt"></i> <?= clean($siteName) ?></h3>
                <p>Professional DJ, LED wall, sound, lighting and full event setup.</p>
                <div class="social-links">
                    <a href="<?= clean($social_facebook) ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= clean($social_instagram) ?>" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?= clean($social_youtube) ?>" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', clean($phone)) ?>" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#led-wall">LED Wall</a></li>
                    <li><a href="#events">Events</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                </ul>
            </div>
            
            <div class="footer-contact">
                <h4>Contact Info</h4>
                <ul>
                    <li><i class="fas fa-phone"></i> <?= clean($phone) ?></li>
                    <li><i class="fas fa-envelope"></i> <?= clean($email) ?></li>
                    <li><i class="fas fa-map-marker-alt"></i> <?= clean($address) ?></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= clean($siteName) ?>. All Rights Reserved.</p>
            <p class="footer-credit">Made with <i class="fas fa-heart"></i> for unforgettable events</p>
        </div>
    </div>
</footer>

<!-- ===== SCRIPTS ===== -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="assets/js/main.js"></script>

<script>
// Initialize AOS
AOS.init({
    duration: 800,
    once: true,
    offset: 100
});

// Initialize Slick Slider for Reviews
$(document).ready(function(){
    $('.reviews-slider').slick({
        dots: true,
        infinite: true,
        speed: 500,
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 4000,
        responsive: [
            { breakpoint: 1024, settings: { slidesToShow: 2 } },
            { breakpoint: 768, settings: { slidesToShow: 1 } }
        ]
    });
});

// Counter Animation
document.addEventListener('DOMContentLoaded', function() {
    const statItems = document.querySelectorAll('.stat-item');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const count = parseFloat(target.dataset.count);
                const numberElement = target.querySelector('.stat-number');
                
                if (count % 1 === 0) {
                    // Integer counter
                    let current = 0;
                    const increment = Math.ceil(count / 50);
                    const interval = setInterval(() => {
                        current += increment;
                        if (current >= count) {
                            current = count;
                            clearInterval(interval);
                        }
                        numberElement.textContent = current;
                    }, 30);
                } else {
                    // Float counter (for rating)
                    let current = 0;
                    const increment = count / 50;
                    const interval = setInterval(() => {
                        current += increment;
                        if (current >= count) {
                            current = count;
                            clearInterval(interval);
                        }
                        numberElement.textContent = current.toFixed(1);
                    }, 30);
                }
                
                observer.unobserve(target);
            }
        });
    }, { threshold: 0.5 });
    
    statItems.forEach(item => observer.observe(item));
});

// Mobile menu toggle
const menuBtn = document.getElementById('menuBtn');
const navLinks = document.getElementById('navLinks');

if (menuBtn && navLinks) {
    menuBtn.addEventListener('click', function() {
        navLinks.classList.toggle('active');
        this.querySelector('i').classList.toggle('fa-bars');
        this.querySelector('i').classList.toggle('fa-times');
    });
}

// Close menu on link click (mobile)
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        if (navLinks) {
            navLinks.classList.remove('active');
            if (menuBtn) {
                menuBtn.querySelector('i').classList.remove('fa-times');
                menuBtn.querySelector('i').classList.add('fa-bars');
            }
        }
    });
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        const target = document.querySelector(targetId);
        if (target) {
            const navHeight = document.getElementById('navbar')?.offsetHeight || 80;
            const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navHeight;
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// Navbar background on scroll
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (navbar) {
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
});

// Gallery Lightbox
document.querySelectorAll('.gallery-item').forEach(item => {
    item.addEventListener('click', function() {
        const img = this.querySelector('img');
        if (img) {
            const lightbox = document.createElement('div');
            lightbox.className = 'lightbox-overlay';
            lightbox.innerHTML = `
                <span class="lightbox-close">&times;</span>
                <img src="${img.src}" alt="${img.alt}">
            `;
            document.body.appendChild(lightbox);
            document.body.style.overflow = 'hidden';
            
            lightbox.addEventListener('click', function(e) {
                if (e.target === this || e.target.classList.contains('lightbox-close')) {
                    this.remove();
                    document.body.style.overflow = '';
                }
            });
            
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const lb = document.querySelector('.lightbox-overlay');
                    if (lb) {
                        lb.remove();
                        document.body.style.overflow = '';
                    }
                }
            });
        }
    });
});
</script>