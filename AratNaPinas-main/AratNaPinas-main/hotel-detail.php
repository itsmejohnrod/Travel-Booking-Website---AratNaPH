<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Details</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <link rel="stylesheet" href="style/hotel-detail.css" />
</head>
<body>

  <!-- Header / Navbar -->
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
      <?php echo get_auth_link(); ?>
      <a href="book-now.php">Book Now</a>
    </div>
  </header>

  <!-- Main Content -->
  <div class="main-wrapper">
    <div class="container">
      <div class="grid">

        <!-- Main Section -->
        <main>
          <!-- Hotel Header -->
          <div class="flex justify-between items-start gap-4">
            <div>
              <h1 id="hotel-name">Loading...</h1>
              <div class="text-gray-600" id="hotel-address"></div>
              <div class="mt-2 flex items-center gap-3">
                <div id="hotel-rating" class="bg-green-500 rounded px-3 py-1 font-semibold text-sm">&nbsp;</div>
                <div class="text-sm text-gray-700" id="hotel-reviews">&nbsp;</div>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <div id="price-badge" class="px-3 py-2 text-xl bg-blue-600 text-white rounded font-bold">&nbsp;</div>
              <div class="text-sm text-gray-500">per night</div>
            </div>
          </div>

          <!-- Hotel Image -->
          <div class="mt-4">
            <div class="w-full h-72 rounded overflow-hidden shadow">
              <img id="carousel-image" src="" class="w-full h-72 object-cover" alt="Hotel image" style="cursor:pointer;">
            </div>
          </div>

          <!-- About Section -->
          <section class="mt-6">
            <h2 class="mb-3">About this property</h2>
            <p id="hotel-description">&nbsp;</p>
            <div id="amenities-list" class="mt-4 grid-cols-2 sm:grid-cols-3 gap-3 text-sm text-gray-700"></div>
          </section>

          <!-- Rooms & Rates -->
          <section class="mt-6">
            <h2 class="mb-3">Rooms & rates</h2>
            <div id="rooms-list" class="space-y-4"></div>
          </section>
        </main>

        <!-- Sidebar -->
        <aside>
          <div class="sticky bg-white p-6 rounded shadow-lg">
            <h3 class="mb-3">Check Availability</h3>
            <label class="block text-xs">Check-in
              <input id="check-in" type="date" class="w-full p-2 border rounded">
            </label>
            <label class="block text-xs">Check-out
              <input id="check-out" type="date" class="w-full p-2 border rounded">
            </label>
            <label class="block text-xs">Guests
              <input id="guests" type="number" min="1" value="2" class="w-full p-2 border rounded mb-4">
            </label>
            <div class="mt-2 text-sm text-gray-600">Selected</div>
            <div class="font-semibold" id="selected-room-name">&nbsp;</div>
            <div class="text-sm text-gray-700" id="selected-room-price">&nbsp;</div>
            <div class="mt-3 text-right">
              <div id="total-price">&nbsp;</div>
              <div id="nights-count" class="text-xs text-gray-500"></div>
            </div>
            <button id="reserve-btn" class="mt-4 w-full px-4 py-2 bg-blue-500 hover:bg-blue-600 rounded text-white font-semibold">Reserve</button>
            <div id="booking-message" class="mt-3 text-sm text-green-700"></div>
          </div>
        </aside>

      </div>
    </div>
  </div>

  <!-- Gallery Modal -->
  <div id="gallery-modal" class="gallery-modal hidden" role="dialog" aria-hidden="true" aria-label="Image gallery">
    <div class="gallery-backdrop" data-action="close" tabindex="-1"></div>
    <div class="gallery-content" role="document">
      <button class="gallery-close" aria-label="Close gallery" data-action="close">✕</button>
      <button class="gallery-prev" aria-label="Previous image" data-action="prev">‹</button>
      <img id="gallery-main-image" src="" alt="" />
      <button class="gallery-next" aria-label="Next image" data-action="next">›</button>
      <div class="gallery-thumbs" id="gallery-thumbs" aria-hidden="false"></div>
    </div>
  </div>

  <!-- JS Scripts -->
  <script src="js/gallery.js"></script>
  <script src="js/hotel-detail.js"></script>
</body>
</html>
