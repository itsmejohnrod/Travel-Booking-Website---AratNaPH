<!doctype html>
<html><head><meta charset="utf-8"><meta http-equiv="refresh" content="0;url=hotel-detail.html?id=somerset"><title>Redirecting…</title></head>
<body>If you are not redirected automatically, <a href="../hotel-detail.php?id=somerset">click here</a>.</body></html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Somerset Millennium Makati Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="style/hotel-detail-2.css" />
</head>
<body>
  <header>
    <a href="../index.php" class="logo"><img src="../images/Logo.png" alt="AratNaPH Logo"></a>
    <nav>
      <a href="../Destination.php">Destinations</a>
      <a href="../Hotel.php">Hotels</a>
      <a href="../About Us.php">About Us</a>
      <a href="../Contact.php">Contact</a>
    </nav>
    <div><a href="../Sign In.php">Sign In</a> | <a href="../Book Now.php">Book Now</a></div>
  </header>
  <div class="main-wrapper">
    <div id="app" class="max-w-6xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
      <main class="lg:col-span-2">
        <div class="flex justify-between items-start gap-4">
          <div>
            <h1 class="text-3xl font-bold">Somerset Millennium Makati</h1>
            <div class="text-sm text-gray-600">Salcedo Village, Makati City, Metro Manila</div>
            <div class="mt-2 flex items-center gap-3">
              <div class="bg-blue-500 text-white rounded px-3 py-1 font-semibold text-sm">Very Good <span class="ml-1">8.0</span></div>
              <div class="text-sm text-gray-700">980 reviews</div>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <div class="px-3 py-2 text-xl bg-blue-600 text-white rounded font-bold">₱6,200</div>
            <div class="text-sm text-gray-500">per night</div>
          </div>
        </div>
        <div class="mt-4">
          <div class="w-full h-72 rounded overflow-hidden shadow">
            <img src="../images/Hotel2.jpg" class="w-full h-full object-cover" alt="Somerset Millennium Makati Main Image">
          </div>
        </div>
        <section class="mt-6 bg-white p-6 rounded shadow-lg">
          <h2 class="text-xl font-medium mb-3">About this property</h2>
          <p class="text-gray-700">Somerset Millennium offers elegant and spacious serviced residences, ideal for extended stays. Guests enjoy the convenience of being close to the Ayala Triangle Gardens and major corporate offices, complete with a full range of luxurious amenities.</p>
          <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm text-gray-700">
            <div class="flex items-center gap-2"><i class="fas fa-kitchen-set text-blue-500"></i> Kitchenette</div>
            <div class="flex items-center gap-2"><i class="fas fa-bath text-blue-500"></i> Free Toiletries</div>
            <div class="flex items-center gap-2"><i class="fas fa-swimming-pool text-blue-500"></i> Rooftop Pool</div>
            <div class="flex items-center gap-2"><i class="fas fa-dumbbell text-blue-500"></i> Fitness Studio</div>
            <div class="flex items-center gap-2"><i class="fas fa-user-friends text-blue-500"></i> Family Suites</div>
          </div>
        </section>
        <section class="mt-6">
          <h2 class="text-xl font-medium mb-3">Rooms & rates</h2>
          <div class="space-y-4">
            <div class="p-4 border rounded bg-white flex justify-between items-center">
              <div><h4 class="font-semibold">Studio Executive</h4><p class="text-sm text-gray-500">2 Guests • Free cancellation</p></div>
              <div class="text-right"><div class="text-xl font-bold">₱6,200</div><button onclick="window.location.href='../Book Now.php'" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Reserve</button></div>
            </div>
          </div>
        </section>
      </main>
      <aside class="lg:col-span-1">
        <div class="sticky top-20 bg-white p-6 rounded shadow-lg">
          <h3 class="text-lg font-bold mb-3">Check Availability</h3>
          <input type="date" class="w-full p-2 border rounded mb-3">
          <input type="date" class="w-full p-2 border rounded mb-3">
          <input type="number" placeholder="Guests" min="1" value="2" class="w-full p-2 border rounded mb-4">
          <button onclick="window.location.href='../Book Now.php'" class="w-full px-4 py-3 bg-red-500 hover:bg-red-600 rounded text-white font-semibold">Check Prices</button>
        </div>
      </aside>
    </div>
  </div>
</body>
</html>

