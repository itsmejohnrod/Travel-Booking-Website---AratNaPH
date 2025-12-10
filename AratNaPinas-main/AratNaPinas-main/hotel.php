<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Look for Hotels</title>
<link rel="stylesheet" href="style/hotel.css" />
</head>
<body>

<header>
    <a href="index.php" class="logo">
        <img src="images/Logo.png" alt="AratNaPH Logo">
    </a>

    <nav>
        <a href="destination.php">Destinations</a>
        <a href="hotel.php" style="background:#fff; padding:6px 12px; border-radius:20px;">Hotels</a>
        <a href="packages.php">Packages</a>
        <a href="about-us.php">About Us</a>
        <a href="contact.php">Contact</a>
    </nav>

    <div class="auth-links">
        <?php echo get_auth_link(); ?> | <a href="book-now.php">Book Now</a>
    </div>
</header>

<h1 class="title">Look for Hotels</h1>

<div class="grid" id="hotels-grid">
    <!-- Hotel cards will be rendered here by js/hotels.php -->
    <!-- NOTE: script served as PHP so it can be edited server-side -->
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
            <a href="about-us.php">About Us</a>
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
            <p>📞 +63 900 000 0000</p>
            <p>✉ support@aratnaph.com</p>
        </div>
    </div>
</footer>

<?php
    $hot_js = 'js/hotels.js';
    $hot_ver = file_exists($hot_js) ? filemtime($hot_js) : time();
?>
<script src="js/hotels.js?v=<?php echo $hot_ver; ?>"></script>

</body>
</html>

