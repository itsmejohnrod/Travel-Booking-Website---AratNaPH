<?php
/**
 * Admin Dashboard - PHP Version
 * Displays admin overview with recent bookings and statistics
 */

session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin-login.php');
    exit;
}

require_once 'config/database.php';

// Get database connection
$database = new Database();
$conn = $database->getConnection();

$bookings = [];
$total_bookings = 0;
$total_users = 0;
$total_revenue = 0;

if ($conn) {
    try {
        // Get recent bookings (last 10) with only essential info
        $stmt = $conn->prepare("SELECT
                                   b.id,
                                   b.booking_type,
                                   b.created_at,
                                   b.total_price,
                                   b.status,
                                   COALESCE(h.name, t.name) as item_name,
                                   u.first_name,
                                   u.last_name
                               FROM bookings b
                               LEFT JOIN hotels h ON b.hotel_id = h.id
                               LEFT JOIN tours t ON b.tour_id = t.id
                               LEFT JOIN users u ON b.user_id = u.id
                               ORDER BY b.created_at DESC
                               LIMIT 10");
        $stmt->execute();
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total bookings count
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM bookings");
        $stmt->execute();
        $total_bookings = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        // Get total users count (excluding admin)
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE user_type = 'user'");
        $stmt->execute();
        $total_users = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        // Get total revenue
        $stmt = $conn->prepare("SELECT SUM(total_price) as revenue FROM bookings WHERE payment_status = 'paid'");
        $stmt->execute();
        $revenue_result = $stmt->fetch(PDO::FETCH_ASSOC);
        $total_revenue = $revenue_result['revenue'] ?? 0;

    } catch(PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style/admin.css">
</head>
<body>
<header>
    <a href="index.php" class="logo">
        <img src="images/Logo.png" alt="AratNaPH Logo">
    </a>
    <nav>
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="manage-user.php">Manage Users</a>
        <a href="reports.php">Reports</a>
    </nav>
    <div style="display: flex; align-items: center;">
        <span style="margin-right: 20px; color: #333;">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</span>
        <button class="logout-btn" onclick="window.location.href='admin-logout.php'">Log Out</button>
    </div>
</header>
<div class="container">
    <h1 style="text-align:center;">Admin Dashboard</h1>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-label">Total Bookings</div>
            <div class="stat-number"><?php echo $total_bookings; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Total Users</div>
            <div class="stat-number"><?php echo $total_users; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-number">₱<?php echo number_format($total_revenue, 2); ?></div>
        </div>
    </div>

    <div class="card">
        <h2>Overview</h2>
        <p>Welcome, Admin! Here you can manage bookings, users, and view reports.</p>
    </div>

    <div class="card">
        <h2>Recent Bookings</h2>
        <?php if (empty($bookings)): ?>
            <p>No bookings found.</p>
        <?php else: ?>
            <table class="booking-table">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Booking</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(($booking['first_name'] ?? 'Guest') . ' ' . ($booking['last_name'] ?? '')); ?></td>
                            <td><?php echo htmlspecialchars($booking['item_name'] ?? 'N/A'); ?></td>
                            <td>₱<?php echo number_format($booking['total_price'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo htmlspecialchars($booking['status']); ?>">
                                    <?php echo htmlspecialchars(ucfirst($booking['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
