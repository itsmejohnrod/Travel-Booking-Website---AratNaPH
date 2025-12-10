<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Tour Packages & Deals</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
<link rel="stylesheet" href="style/packages.css" />
</head>
<body>
<header>
    <a href="index.php" class="logo">
        <img src="images/Logo.png" alt="AratNaPH Logo">
    </a>
    <nav>
        <a href="destination.php">Destinations</a>
        <a href="hotel.php">Hotels</a>
        <a href="packages.php" class="active">Packages</a>
        <a href="about-us.php">About Us</a>
        <a href="contact.php">Contact</a>
    </nav>
    <div class="auth-links">
        <?php echo get_auth_link(); ?> | <a href="book-now.php">Book Now</a>
    </div>
</header>

<h1 class="title">Exclusive Tour Packages & Deals</h1>

<div class="search-filter">
    <select id="destination-filter" onchange="filterPackages()">
        <option value="all">All Destinations</option>
        <option value="El Nido">El Nido</option>
        <option value="Boracay">Boracay</option>
        <option value="Bohol">Bohol</option>
        <option value="Cebu">Cebu</option>
        <option value="Baguio">Baguio</option>
        <option value="Manila">Manila</option>
    </select>

    <select id="price-filter" onchange="filterPackages()">
        <option value="all">All Prices</option>
        <option value="under10k">Under ₱10,000</option>
        <option value="over10k">₱10,000 and Up</option>
    </select>

    <button onclick="filterPackages()">Search Packages</button>
</div>

<div class="grid" id="package-grid">
    <!-- Cards will be rendered here by js/packages.js -->
</div>

<footer>
    <div class="footer-grid">
        <div>
            <strong>AratNaPH</strong>
            <p>Your trusted partner for discovering the beauty of the Philippines.</p>
        </div>
        <div>
            <h4>Quick Links</h4>
            <a href="destination.php">Destinations</a>
            <a href="hotel.php">Hotels</a>
            <a href="packages.php">Packages</a>
            <a href="book-now.php">Book Now</a>
        </div>
        <div>
            <h4>Support</h4>
            <a href="#">Help Center</a>
            <a href="contact.php">Contact Us</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
        </div>
        <div>
            <h4>Contact Info</h4>
            <p>📍 Manila, Philippines</p>
            <p>📞 +63 912 345 6789</p>
            <p>📧 support@aratnaph.com</p>
        </div>
    </div>
</footer>

<!-- Shared gallery modal (used by package cards & tour pages) -->
<div id="gallery-modal" class="gallery-modal hidden" role="dialog" aria-hidden="true" aria-label="Image gallery" style="display:none;">
    <div class="gallery-backdrop" data-action="close" tabindex="-1"></div>
    <div class="gallery-content" role="document">
        <button class="gallery-close" aria-label="Close gallery" data-action="close">✕</button>
        <button class="gallery-prev" aria-label="Previous image" data-action="prev">‹</button>
        <img id="gallery-main-image" src="" alt="" />
        <button class="gallery-next" aria-label="Next image" data-action="next">›</button>
        <div class="gallery-thumbs" id="gallery-thumbs" aria-hidden="false"></div>
    </div>
</div>

<script src="js/gallery.js"></script>
<?php
    $pkg_js = 'js/packages.js';
    $pkg_ver = file_exists($pkg_js) ? filemtime($pkg_js) : time();
?>
<script src="js/packages.js?v=<?php echo $pkg_ver; ?>"></script>
</body>
</html>

