<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Love the Philippines</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="style/style.css" />

</head>
<body>

<header>
    <a href="index.php" class="logo">
        <img src="images/Logo.png" alt="AratNaPH Logo">
    </a>

    <nav>
        <a href="destination.php">Destinations</a>
        <a href="hotel.php">Hotels</a>
        <a href="packages.php">Packages</a>
        <a href="about-us.php">About Us</a>
        <a href="contact.php">Contact</a>
    </nav>

    <div class="auth-links">
        <?php echo get_auth_link(); ?> | <a href="book-now.php">Book Now</a>
    </div>
</header>

<div class="hero">
    <h1>Arat Na, Pinas!</h1>
    <h2>Discover the Philippines like never before</h2>
</div>

<form class="search-bar" id="search-form">
    <label for="destination" style="display:none;">Destination</label>
    <select id="destination" name="destination">
        <option value="">Where to?</option>
        <option value="palawan">Palawan</option>
        <option value="boracay">Boracay</option>
        <option value="cebu">Cebu</option>
        <option value="bohol">Bohol</option>
        <option value="baguio">Baguio</option>
        <option value="manila">Manila</option>
    </select>

    <label for="check-in" style="display:none;">Check-in</label>
    <input type="date" id="check-in" name="checkIn">

    <label for="check-out" style="display:none;">Check-out</label>
    <input type="date" id="check-out" name="checkOut">

    <label for="guests" style="display:none;">Guests</label>
    <select id="guests" name="guests">
        <option value="1">1 Guest</option>
        <option value="2">2 Guests</option>
        <option value="3">3 Guests</option>
        <option value="4">4+ Guests</option>
    </select>

    <button type="submit">Search</button>
</form>

<script>
document.getElementById('search-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const destination = document.getElementById('destination').value;
    const checkIn = document.getElementById('check-in').value;
    const checkOut = document.getElementById('check-out').value;

    if (destination) {
        window.location.href = `packages.php?destination=${destination}`;
    } else if (checkIn && checkOut) {
        window.location.href = `hotel.php?check_in=${checkIn}&check_out=${checkOut}`;
    } else {
        window.location.href = 'packages.php';
    }
});
</script>

<h3>Featured Destinations</h3>
<div class="destinations">
    <div class="card" style="background-image: url('images/Palawan.jpg');" onclick="window.location.href='destination.php'">
        <span>Palawan</span>
    </div>
    <div class="card" style="background-image: url('images/Boracay.jpg');" onclick="window.location.href='destination.php'">
        <span>Boracay</span>
    </div>
    <div class="card" style="background-image: url('images/Bohol.jpg');" onclick="window.location.href='destination.php'">
        <span>Bohol</span>
    </div>
    <div class="card" style="background-image: url('images/Baguio.jpg');" onclick="window.location.href='destination.php'">
        <span>Baguio</span>
    </div>
</div>
<button class="view-btn" onclick="window.location.href='destination.php'">View All Destinations</button>

<h3>Popular Hotels</h3>
<div class="hotels">
    <div class="card" style="background-image: url('images/Hotel1.jpg');" onclick="window.location.href='hotel-detail.php'">
        <span>Manila Bay View</span>
    </div>
    <div class="card" style="background-image: url('images/Hotel2.jpg');" onclick="window.location.href='hotel-detail.php'">
        <span>Beachfront Resort</span>
    </div>
    <div class="card" style="background-image: url('images/Hotel3.jpg');" onclick="window.location.href='hotel-detail.php'">
        <span>City Stay Inn</span>
    </div>
    <div class="card" style="background-image: url('images/Hotel4.jpg');" onclick="window.location.href='hotel-detail.php'">
        <span>Mountain Lodge</span>
    </div>
</div>
<button class="view-btn" onclick="window.location.href='hotel.php'">View All Hotels</button>

<section class="why-choose">
  <h3>Why Choose AratNaPH?</h3>
  <div class="features">
    <div class="feature">
      <i class="fas fa-search-location"></i>
      <h4>Explore Freely</h4>
      <p>With a lots of carefully picked attractions, hotels & more, you’re sure to find joy</p>
    </div>

    <div class="feature">
      <i class="fas fa-tags"></i>
      <h4>Best Price Guarantee</h4>
      <p>Quality activities. Great prices. Plus, earn AratNaPH credits to save more.</p>
    </div>

    <div class="feature">
      <i class="fas fa-mobile-alt"></i>
      <h4>Flexible Booking</h4>
      <p>Book last minute, skip lines & get free cancellation for easier exploring</p>
    </div>

    <div class="feature">
      <i class="fas fa-headset"></i>
      <h4>24/7 Support</h4>
      <p>Read reviews & get reliable customer support. We’re with you at every step.</p>
    </div>
  </div>
</section>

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
</body>
</html>

