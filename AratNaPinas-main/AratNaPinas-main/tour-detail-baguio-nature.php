<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baguio Nature & Mountain Trekking Package</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="style/tour-detail-nature.css" />
</head>
<body>
    <header>
        <a href="index.php" class="logo"><img src="images/Logo.png" alt="AratNaPH Logo"></a>
        <nav>
            <a href="destination.php">Destinations</a>
            <a href="hotel.php">Hotels</a>
            <a href="packages.php">Packages</a>
            <a href="about-us.php">About Us</a>
            <a href="contact.php">Contact</a>
        </nav>
        <div><a href="sign-in.php">Sign In</a> | <a href="book-now.php">Book Now</a></div>
    </header>
    <div class="container">
        <div class="tour-header">
            <h1>Baguio Nature & Mountain Trekking Package</h1>
            <p>Explore the pine forests and scenic trails around Baguio with expert guides and cozy cabin stays.</p>
            <img id="tour-main-image" src="images/baguio-tour.jpg" alt="Baguio Nature" style="width:100%; border-radius:10px; cursor:pointer; margin-top:20px;">
        </div>

        <!-- Gallery modal (shared) -->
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

        <script src="js/gallery.php"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                const img = document.getElementById('tour-main-image');
                if(img){ img.addEventListener('click', ()=> Gallery.open([img.src], 0)); }
            });
        </script>

        <div class="details-grid">
            <div class="sidebar">
                <div class="info-box">
                    <div class="price">₱14,200</div>
                    <p><strong><i class="fas fa-clock"></i> Duration:</strong> 4 Days, 3 Nights</p>
                    <p><strong><i class="fas fa-map-marker-alt"></i> Destination:</strong> Baguio</p>
                    <button class="book-button" onclick="window.location.href='book-now.php'">Book This Tour Now</button>
                </div>

                <div class="inclusions" style="margin-top: 30px;">
                    <h2>What's Included</h2>
                    <ul>
                        <li><i class="fas fa-home"></i> 3-Night Cabin Stay near Camp John Hay</li>
                        <li><i class="fas fa-hiking"></i> Guided Trekking Tour</li>
                        <li><i class="fas fa-leaf"></i> Strawberry Picking Experience</li>
                        <li><i class="fas fa-coffee"></i> Daily Breakfast</li>
                        <li><i class="fas fa-shuttle-van"></i> Round-trip Van Transfers from Manila</li>
                    </ul>
                </div>
            </div>

            <div class="description-content">
                <h2>Full Package Description</h2>
                <p>This tour emphasizes the natural landscapes surrounding Baguio. You'll spend time in the scenic pine-filled environment of Camp John Hay, enjoy a relaxing boat ride on Burnham Park lake, and get hands-on experience picking fresh produce at the famous La Trinidad Strawberry Farm.</p>
                <p>Perfect for outdoor lovers and those seeking a cool, refreshing getaway. The package includes transportation and cozy accommodation away from the city bustle.</p>

                <h2>Itinerary Highlights</h2>
                <ul>
                    <li>Trekking and exploring the Eco-Trail system of Camp John Hay.</li>
                    <li>Visit to the vibrant La Trinidad Strawberry Farm in Benguet.</li>
                    <li>Boat ride and leisure time at Burnham Park.</li>
                    <li>A relaxing evening bonfire experience (seasonal).</li>
                </ul>
            </div>
        </div>
    </div>

    <footer style="background: #333; color: white; padding: 30px 40px; margin-top: 40px;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; max-width: 1200px; margin: 0 auto;">
            <div>
                <strong>AratNaPH</strong>
                <p>Your trusted partner for discovering the beauty of the Philippines.</p>
            </div>
            <div>
                <h4 style="color: #d9eaf1; margin-bottom: 10px;">Quick Links</h4>
                <a href="destination.php" style="color: #ccc; text-decoration: none; display: block; margin-top: 5px;">Destinations</a>
                <a href="hotel.php" style="color: #ccc; text-decoration: none; display: block; margin-top: 5px;">Hotels</a>
                <a href="packages.php" style="color: #ccc; text-decoration: none; display: block; margin-top: 5px;">Packages</a>
                <a href="book-now.php" style="color: #ccc; text-decoration: none; display: block; margin-top: 5px;">Book Now</a>
            </div>
            <div>
                <h4 style="color: #d9eaf1; margin-bottom: 10px;">Support</h4>
                <a href="#" style="color: #ccc; text-decoration: none; display: block; margin-top: 5px;">Help Center</a>
                <a href="contact.php" style="color: #ccc; text-decoration: none; display: block; margin-top: 5px;">Contact Us</a>
                <a href="#" style="color: #ccc; text-decoration: none; display: block; margin-top: 5px;">Privacy Policy</a>
                <a href="#" style="color: #ccc; text-decoration: none; display: block; margin-top: 5px;">Terms & Conditions</a>
            </div>
            <div>
                <h4 style="color: #d9eaf1; margin-bottom: 10px;">Contact Info</h4>
                <p>📍 Manila, Philippines</p>
                <p>📞 <a href="tel:+639123456789" style="color: #ccc;">+63 912 345 6789</a></p>
                <p>📧 <a href="mailto:support@aratnaph.com" style="color: #ccc;">support@aratnaph.com</a></p>
            </div>
        </div>
        <p style="text-align: center; margin-top: 20px; border-top: 1px solid #555; padding-top: 20px;">&copy; 2025 AratNaPH Tours - Discover the Philippines</p>
    </footer>
</body>
</html>

