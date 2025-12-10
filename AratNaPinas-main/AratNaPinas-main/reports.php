<?php
/**
 * Reports - PHP Version
 * Admin interface to view booking reports and statistics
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
$report_stats = [
    'total_bookings' => 0,
    'pending' => 0,
    'confirmed' => 0,
    'completed' => 0,
    'cancelled' => 0,
    'paid' => 0,
    'pending_payment' => 0
];

if ($conn) {
    try {
        // Get all bookings with related info
        $stmt = $conn->prepare("SELECT b.id, b.booking_type, b.total_price, b.status, b.payment_status, b.created_at,
                                      h.name as hotel_name, t.name as tour_name, u.first_name, u.last_name, u.email
                               FROM bookings b
                               LEFT JOIN hotels h ON b.hotel_id = h.id
                               LEFT JOIN tours t ON b.tour_id = t.id
                               LEFT JOIN users u ON b.user_id = u.id
                               ORDER BY b.created_at DESC");
        $stmt->execute();
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate statistics
        foreach ($bookings as $booking) {
            $report_stats['total_bookings']++;
            $report_stats[$booking['status']]++;
            $report_stats[$booking['payment_status']] = ($report_stats[$booking['payment_status']] ?? 0) + 1;
        }
        $report_stats['pending_payment'] = $report_stats['pending'] ?? 0;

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
    <title>Reports</title>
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
        <button class="logout-btn" onclick="window.location.href='admin-logout.php'">Log Out</button>
    </div>
</header>
<div class="container">
    <h1 style="text-align:center;">Booking Reports</h1>

    <!-- Report Statistics -->
    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-label">Total Bookings</div>
            <div class="stat-number"><?php echo $report_stats['total_bookings']; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Confirmed</div>
            <div class="stat-number"><?php echo $report_stats['confirmed']; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Completed</div>
            <div class="stat-number"><?php echo $report_stats['completed']; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Paid</div>
            <div class="stat-number"><?php echo $report_stats['paid']; ?></div>
        </div>
    </div>

    <div class="card">
        <h2>Booking Reports</h2>
        <?php if (empty($bookings)): ?>
            <p>No bookings found.</p>
        <?php else: ?>
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Guest Name</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Package/Hotel</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['id']); ?></td>
                            <td><?php echo htmlspecialchars($booking['first_name'] . ' ' . $booking['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['email'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($booking['booking_type'])); ?></td>
                            <td>
                                <?php
                                if ($booking['booking_type'] === 'hotel') {
                                    echo htmlspecialchars($booking['hotel_name'] ?? 'N/A');
                                } else {
                                    echo htmlspecialchars($booking['tour_name'] ?? 'N/A');
                                }
                                ?>
                            </td>
                            <td>₱<?php echo number_format($booking['total_price'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo htmlspecialchars($booking['status']); ?>">
                                    <?php echo htmlspecialchars(ucfirst($booking['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge payment-<?php echo htmlspecialchars($booking['payment_status']); ?>">
                                    <?php echo htmlspecialchars(ucfirst($booking['payment_status'])); ?>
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
