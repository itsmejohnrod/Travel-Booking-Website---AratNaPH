<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Explore Destinations</title>
<link rel="stylesheet" href="style/destination.css" />
</head>
<body>
<header>
    <a href="index.php" class="logo">
        <img src="images/Logo.png" alt="AratNaPH Logo">
    </a>
    <nav>
        <a href="destination.php" class="active">Destinations</a>
        <a href="hotel.php">Hotels</a>
        <a href="packages.php">Packages</a>
        <a href="about-us.php">About Us</a>
        <a href="contact.php">Contact</a>
    </nav>
    <div class="auth-links">
        <?php echo get_auth_link(); ?> | <a href="book-now.php">Book Now</a>
    </div>
</header>

<h1 class="title">Top Destinations in the Philippines</h1>

<div class="grid">

    <div class="card">
        <img src="images/Palawan.jpg">
        <div class="info">
            <h3>📍 Palawan</h3>
            <p>Known as the 'Last Frontier' with stunning limestone cliffs, crystal-clear waters, and underground rivers.</p>
            <div class="highlights">Top Highlights:</div>
            <ul>
                <li>El Nido</li>
                <li>Coron</li>
                <li>Puerto Princesa Subterranean River</li>
            </ul>
            <button onclick="window.location.href='packages.php?location=Palawan'">View Tours</button>
        </div>
    </div>

    <div class="card">
        <img src="images/Bohol.jpg">
        <div class="info">
            <h3>📍 Bohol</h3>
            <p>Home to the Chocolate Hills, tarsiers, and stunning beaches.</p>
            <div class="highlights">Top Highlights:</div>
            <ul>
                <li>Alona Beach</li>
                <li>Panglao Beach</li>
                <li>Bilar Man-Made Forest</li>
            </ul>
            <button onclick="window.location.href='packages.php?location=Bohol'">View Tours</button>
        </div>
    </div>

    <div class="card">
        <img src="images/Boracay.jpg">
        <div class="info">
            <h3>📍 Boracay</h3>
            <p>Famous for its powdery white sand and vibrant nightlife, perfect for a classic beach getaway.</p>
            <div class="highlights">Top Highlights:</div>
            <ul>
                <li>White Beach</li>
                <li>Puka Beach</li>
                <li>Mount Luho</li>
            </ul>
            <button onclick="window.location.href='packages.php?location=Boracay'">View Tours</button>
        </div>
    </div>

    <div class="card">
        <img src="images/Baguio.jpg">
        <div class="info">
            <h3>📍 Baguio</h3>
            <p>The Summer Capital of the Philippines, offering a cool climate and pine-scented air.</p>
            <div class="highlights">Top Highlights:</div>
            <ul>
                <li>Burnham Park</li>
                <li>Mines View Park</li>
                <li>The Mansion</li>
            </ul>
            <button onclick="window.location.href='packages.php?location=Baguio'">View Tours</button>
        </div>
    </div>

    <div class="card">
        <img src="images/Manila.jpg">
        <div class="info">
            <h3>📍 Manila</h3>
            <p>The capital city, a bustling hub rich in history, from Spanish colonial structures to modern skyscrapers.</p>
            <div class="highlights">Top Highlights:</div>
            <ul>
                <li>Intramuros</li>
                <li>Manila Cathedral</li>
            </ul>
            <button onclick="window.location.href='packages.php?location=Manila'">View Tours</button>
        </div>
    </div>

    <div class="card">
        <img src="images/Cebu.jpg">
        <div class="info">
            <h3>📍 Cebu</h3>
            <p>Rich in history and natural wonders, from beaches to mountains.</p>
            <div class="highlights">Top Highlights:</div>
            <ul>
                <li>Magellan's Cross</li>
                <li>Fort San Pedro</li>
            </ul>
            <button onclick="window.location.href='packages.php?location=Cebu'">View Tours</button>
        </div>
    </div>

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

