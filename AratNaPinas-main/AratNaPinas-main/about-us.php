<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About AratNaPH</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="style/about-us.css" />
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
            <a href="about-us.php" class="active">About Us</a>
            <a href="contact.php">Contact</a>
        </nav>

        <div class="auth-links">
            <?php echo get_auth_link(); ?> | <a href="book-now.php">Book Now</a>
        </div>
    </header>

    <section class="hero">
        <div class="overlay">
            <h1>Discover the Philippines with AratNaPH</h1>
            <p>Your journey begins here. We are passionate about showcasing the beauty, culture, and adventure that the Philippines has to offer, making travel simple and memorable.</p>
        </div>
    </section>

    <div class="content-section">
      <h2>Our Story</h2>
      <p>
        AratNaPH was born from a simple desire: to make discovering the Philippines easier for everyone. From the pristine waters of Palawan to the cultural streets of Vigan.
      </p>
      <p>
        Whether you’re planning a relaxing beach getaway, a mountain escape, or a food-filled city trip, Aratnaph helps you find the perfect place, plan, and price.
      </p>

      <h3>At AratNaPH, we aim to:</h3>
      <ul>
        <li>Make travel simple and convenient through easy online booking.</li>
        <li>Highlight the beauty of local destinations and support Filipino tourism.</li>
        <li>Connect travelers and local tour providers for authentic experiences.</li>
      </ul>

      <p>Your next adventure is just a click away — Arat na with Aratnaph!</p>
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
</body>
</html>

