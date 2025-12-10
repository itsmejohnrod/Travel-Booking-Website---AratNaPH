<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: sign-in.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = null;
$bookings = [];

$database = new Database();
$conn = $database->getConnection();

if ($conn) {
    try {
        // Get user info
        $stmt = $conn->prepare("SELECT id, email, first_name, last_name, phone, address, created_at, user_type FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Get bookings if user exists
        if ($user) {
            $stmt = $conn->prepare("
                SELECT b.*, h.name AS hotel_name, t.name AS tour_name, hr.room_type
                FROM bookings b
                LEFT JOIN hotels h ON b.hotel_id = h.id
                LEFT JOIN tours t ON b.tour_id = t.id
                LEFT JOIN hotel_rooms hr ON b.room_id = hr.id
                WHERE b.user_id = ?
                ORDER BY b.created_at DESC
            ");
            $stmt->execute([$user_id]);
            $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>
<link rel="stylesheet" href="AratNaPH_12-01-2025/styles.css">
<link rel="stylesheet" href="style/user-dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">

</head>
<body>
<header>
    <a href="index.php" class="logo">
        <img src="./images/Logo.png" alt="AratNaPH Logo">
    </a>
    <nav>
        <a href="destination.php">Destinations</a>
        <a href="hotel.php">Hotels</a>
        <a href="packages.php">Packages</a>
        <a href="about-us.php">About Us</a>
        <a href="contact.php">Contact</a>
    </nav>
    <div class="auth-links">
        <a href="book-now.php">Book Now</a>
        <a href="user-logout.php" title="Log Out"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</header>

<div class="container">
    <h1 style="text-align:center;">User Dashboard</h1>

    <?php if ($user): ?>
        <div class="card">
            <h2>Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</h2>
            <p>Here you can view your bookings, update your profile, and explore new packages.</p>

            <h3>Your Profile</h3>
            <div class="user-info">
                <div class="info-box">
                    <div class="info-label">Full Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></div>
                </div>
                <div class="info-box">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>
                <div class="info-box">
                    <div class="info-label">Phone</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></div>
                </div>
                <div class="info-box">
                    <div class="info-label">Member Since</div>
                    <div class="info-value"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>My Bookings</h2>
            <?php if (empty($bookings)): ?>
                <p>You haven't made any bookings yet.</p>
                <a class="book-now-btn" href="packages.php">Explore Packages</a>
                <a class="book-now-btn" href="hotel.php" style="margin-left: 10px;">Book Hotels</a>
            <?php else: ?>
                <table class="booking-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Package/Hotel</th>
                            <th>Dates</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(ucfirst($booking['booking_type'])); ?></td>
                            <td>
                                <?php
                                if ($booking['booking_type'] === 'hotel') {
                                    echo htmlspecialchars($booking['hotel_name'] ?? 'N/A');
                                    if ($booking['room_type']) {
                                        echo ' - ' . htmlspecialchars($booking['room_type']);
                                    }
                                } else {
                                    echo htmlspecialchars($booking['tour_name'] ?? 'N/A');
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                if ($booking['check_in_date'] && $booking['check_out_date']) {
                                    echo date('M d', strtotime($booking['check_in_date'])) . ' - ' . date('M d', strtotime($booking['check_out_date']));
                                } elseif ($booking['travel_date']) {
                                    echo date('M d, Y', strtotime($booking['travel_date']));
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </td>
                            <td>₱<?php echo number_format($booking['total_price'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo htmlspecialchars($booking['status']); ?>">
                                    <?php echo htmlspecialchars(ucfirst($booking['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars(ucfirst($booking['payment_status'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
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
