<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Manila City Lights & Lifestyle Tour</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="style/tour-detail-modern.css" />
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
            <h1>Modern Manila City Lights & Lifestyle Tour</h1>
            <p>Experience the vibrant, modern districts of Metro Manila with premium dining, shopping, and skyline views.</p>
            <img id="tour-main-image" src="images/manila-tour.jpg" alt="Modern Manila" style="width:100%; border-radius:10px; cursor:pointer; margin-top:20px;">

        <!-- Gallery modal (reused site-wide) -->
        <div id="gallery-modal" class="gallery-modal" style="display:none;">
            <div class="gallery-inner">
                <button class="gallery-close" onclick="Gallery.close()">&times;</button>
                <img id="gallery-main-image" src="" alt="" />
                <div id="gallery-thumbs" class="gallery-thumbs"></div>
                <button class="gallery-prev" onclick="Gallery.prev()">&lsaquo;</button>
                <button class="gallery-next" onclick="Gallery.next()">&rsaquo;</button>
            </div>
        </div>

        <script src="js/gallery.php"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                const img = document.getElementById('tour-main-image');
                if(img){
                    img.addEventListener('click', function(){
                        Gallery.open([img.src], 0);
                    });
                }
            });
        </script>

        </div>

        <div class="details-grid">
            <div class="sidebar">
                <div class="info-box">
                    <div class="price">₱6,800</div>
                    <p><strong><i class="fas fa-clock"></i> Duration:</strong> 2 Days, 1 Night</p>
                    <p><strong><i class="fas fa-map-marker-alt"></i> Destination:</strong> Manila (Modern)</p>
                    <button class="book-button" onclick="window.location.href='book-now.php'">Book This Tour Now</button>
                </div>

                <div class="inclusions" style="margin-top: 30px;">
                    <h2>What's Included</h2>
                    <ul>
                        <li><i class="fas fa-star"></i> 1-Night 4-Star Hotel in Makati</li>
                        <li><i class="fas fa-utensils"></i> Welcome Dinner at a BGC Restaurant</li>
                        <li><i class="fas fa-shopping-bag"></i> Shopping Shuttle Access</li>
                        <li><i class="fas fa-cocktail"></i> Entrance to a Rooftop Bar</li>
                        <li><i class="fas fa-plane"></i> Airport Transfers</li>
                    </ul>
                </div>
            </div>

            <div class="description-content">
                <h2>Full Package Description</h2>
                <p>See the skyscrapers, art, and high-end shopping that define today's Metro Manila. This package focuses on the premier financial and lifestyle districts like Makati and Bonifacio Global City (BGC), offering a glimpse into the city's modern, upscale energy.</p>
                <p>Enjoy contemporary dining, luxury shopping, and a vibrant nightlife scene, all while staying in a premium location at the heart of the city.</p>

                <h2>Itinerary Highlights</h2>
                <ul>
                    <li>Guided art and mural walk in BGC's public spaces.</li>
                    <li>Premium shopping experience in Makati's luxury malls (Greenbelt/Glorietta).</li>
                    <li>Evening view of the city skyline from a renowned rooftop bar.</li>
                    <li>Free time for contemporary dining and leisure.</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        &copy; 2025 AratNaPH Tours - Discover the Philippines
    </footer>
</body>
</html>

