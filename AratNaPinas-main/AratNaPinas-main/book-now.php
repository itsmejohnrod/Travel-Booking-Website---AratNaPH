<?php
session_start();

// Require user to be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: sign-in.php');
    exit;
}

// Connect to database
require_once 'config/database.php';
$database = new Database();
$conn = $database->getConnection();

// Fetch logged-in user's info
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT first_name, last_name, email, phone, address FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Complete Your Booking</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
<link rel="stylesheet" href="style/book-now.css" />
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
        <span>Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</span> |
        <a href="sign-out.php">Sign Out</a>
    </div>
</header>

<h1>Complete Your Booking</h1>
<p class="subtitle">Enter your details and payment information to confirm your trip.</p>

<div class="form-container">
    <form id="booking-form">
        <div class="section-title">
            <i class="fas fa-user-check"></i> Traveler Information
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="fname">First Name</label>
                <input type="text" id="fname" name="firstName" value="<?php echo htmlspecialchars($user['first_name']); ?>" required />
            </div>
            <div class="form-group">
                <label for="lname">Last Name</label>
                <input type="text" id="lname" name="lastName" value="<?php echo htmlspecialchars($user['last_name']); ?>" required />
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required />
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phoneNumber" value="<?php echo htmlspecialchars($user['phone']); ?>" />
            </div>
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label for="address">Address</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user['address']); ?>" required />
        </div>


        <div class="summary-box">
            <p><strong>Booking Summary</strong><span>Details</span></p>
            <p>Base Price:<span id="base-price">₱0.00</span></p>
            <p>Service Fee:<span id="service-fee">₱500.00</span></p>
            <p>Taxes (5%):<span id="taxes">₱0.00</span></p>
            <hr />
            <p><strong>Total:</strong><strong id="total-price">₱0.00</strong></p>
        </div>

        <button class="confirm-btn" type="submit">Confirm Booking</button>
        <div id="booking-status" style="margin-top: 15px; padding: 10px; display: none;"></div>
    </form>
</div>

<script>
// Calculate booking summary
function updateBookingSummary() {
    const params = new URLSearchParams(window.location.search);
    const price = params.get('price') ? parseFloat(params.get('price')) : 0;
    const nights = params.get('nights') ? parseInt(params.get('nights')) : 1;

    const basePrice = price * nights;
    const serviceFee = 500;
    const taxes = Math.round(basePrice * 0.05);
    const total = basePrice + serviceFee + taxes;

    document.getElementById('base-price').textContent = '₱' + basePrice.toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});
    document.getElementById('service-fee').textContent = '₱' + serviceFee.toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});
    document.getElementById('taxes').textContent = '₱' + taxes.toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});
    document.getElementById('total-price').textContent = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});

    return total;
}

updateBookingSummary();

document.getElementById('booking-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const statusDiv = document.getElementById('booking-status');
    statusDiv.style.display = 'block';
    statusDiv.textContent = 'Processing booking...';
    statusDiv.style.color = '#333';

    const total = parseFloat(document.getElementById('total-price').textContent.replace('₱','').replace(',','')) || 0;
    const params = new URLSearchParams(window.location.search);

    const formData = {
        user_id: <?php echo $user_id; ?>,
        booking_type: params.get('hotel_id') ? 'hotel' : 'tour',
        hotel_id: params.get('hotel_id') || null,
        tour_id: params.get('tour_id') || null,
        room_id: params.get('room_id') || null,
        check_in: params.get('check_in') || null,
        check_out: params.get('check_out') || null,
        travel_date: params.get('travel_date') || null,
        guests: parseInt(params.get('guests')) || 1,
        first_name: document.getElementById('fname').value,
        last_name: document.getElementById('lname').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        address: document.getElementById('address').value,
        total_price: total
    };

    try {
        const response = await fetch('backend/process_booking.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify(formData)
        });
        const result = await response.json();

        if(result.success){
            statusDiv.textContent = 'Booking confirmed! Booking ID: ' + result.booking_id;
            statusDiv.style.color = '#28a745';
            document.getElementById('booking-form').reset();
        } else {
            statusDiv.textContent = 'Error: ' + result.message;
            statusDiv.style.color = '#dc3545';
        }
    } catch(err) {
        statusDiv.textContent = 'Error: Failed to process booking';
        statusDiv.style.color = '#dc3545';
        console.error(err);
    }
});
</script>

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
