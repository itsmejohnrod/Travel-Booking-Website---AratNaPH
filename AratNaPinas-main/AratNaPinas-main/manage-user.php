<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin-login.php');
    exit;
}

require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

$users = [];
if ($conn) {
    try {
        // Get all non-admin users
        $stmt = $conn->prepare("
            SELECT id, email, first_name, last_name, phone, address, created_at
            FROM users
            WHERE user_type = 'user'
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
    }
}


// Handle booking updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_booking'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    $payment_status = $_POST['payment_status'];

    $stmt = $conn->prepare("UPDATE bookings SET status = ?, payment_status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$status, $payment_status, $booking_id]);
    header("Location: manage-user.php"); // refresh page
    exit;
}

// Optional: fetch bookings if a user is selected
$selected_user_id = $_GET['user_id'] ?? null;
$bookings = [];
if ($selected_user_id) {
    $stmt = $conn->prepare("
        SELECT b.id, b.booking_type, b.status, b.payment_status,
               h.name AS hotel_name, t.name AS tour_name, hr.room_type,
               b.check_in_date, b.check_out_date, b.travel_date, b.total_price
        FROM bookings b
        LEFT JOIN hotels h ON b.hotel_id = h.id
        LEFT JOIN tours t ON b.tour_id = t.id
        LEFT JOIN hotel_rooms hr ON b.room_id = hr.id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC
    ");
    $stmt->execute([$selected_user_id]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Handle user deletion
if (isset($_GET['delete_user'])) {
    $delete_user_id = (int)$_GET['delete_user'];

    // Double-check that the user is not an admin
    $stmt = $conn->prepare("SELECT user_type FROM users WHERE id = ?");
    $stmt->execute([$delete_user_id]);
    $user_type = $stmt->fetchColumn();

    if ($user_type === 'user') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$delete_user_id]);
        header("Location: manage-user.php");
        exit;
    } else {
        echo "<script>alert('Admin accounts cannot be deleted.');</script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users</title>
<link rel="stylesheet" href="style/admin.css">
<style>
.action-link { margin-right: 10px; text-decoration: none; cursor: pointer; }
.booking-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.booking-table th, .booking-table td { border: 1px solid #ccc; padding: 8px; }
.booking-table th { background: #f1f1f1; }
select { padding: 4px; }
</style>
</head>
<body>
<header>
    <a href="index.php" class="logo"><img src="images/Logo.png" alt="Logo"></a>
    <nav>
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="manage-user.php">Manage Users</a>
        <a href="reports.php">Reports</a>
    </nav>
    <div style="display:flex; align-items:center;">
        <button class="logout-btn" onclick="window.location.href='admin-logout.php'">Log Out</button>
    </div>
</header>
<div class="container">
    <div class="card">
        <h2>Manage Users (<?php echo count($users); ?> Total)</h2>
        <?php if (empty($users)): ?>
            <p>No users found.</p>
        <?php else: ?>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['first_name'].' '.$user['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <a class="action-link" href="manage-user.php?user_id=<?php echo $user['id']; ?>">View Bookings</a>
                            <a class="action-link" style="color:#dc3545;"
                                href="manage-user.php?delete_user=<?php echo $user['id']; ?>"
                                onclick="return confirm('Are you sure you want to delete this user?');">
                                Delete
                            </a>

                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <?php if ($selected_user_id && !empty($bookings)): ?>
    <div class="card">
        <h2>Bookings for User ID <?php echo $selected_user_id; ?></h2>
        <table class="booking-table">
            <thead>
                <tr>
                    <th>ID</th><th>Type</th><th>Package/Hotel</th><th>Dates</th>
                    <th>Total Price</th><th>Status</th><th>Payment</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <form method="POST">
                        <td><?php echo $b['id']; ?><input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>"></td>
                        <td><?php echo ucfirst($b['booking_type']); ?></td>
                        <td>
                            <?php
                            if ($b['booking_type']=='hotel') echo htmlspecialchars($b['hotel_name'].' - '.$b['room_type']);
                            else echo htmlspecialchars($b['tour_name']);
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($b['check_in_date'] && $b['check_out_date'])
                                echo date('M d', strtotime($b['check_in_date'])).' - '.date('M d', strtotime($b['check_out_date']));
                            elseif ($b['travel_date'])
                                echo date('M d, Y', strtotime($b['travel_date']));
                            else echo 'N/A';
                            ?>
                        </td>
                        <td>₱<?php echo number_format($b['total_price'],2); ?></td>
                        <td>
                            <select name="status">
                                <option value="pending" <?php if($b['status']=='pending') echo 'selected'; ?>>Pending</option>
                                <option value="confirmed" <?php if($b['status']=='confirmed') echo 'selected'; ?>>Confirmed</option>
                                <option value="completed" <?php if($b['status']=='completed') echo 'selected'; ?>>Completed</option>
                                <option value="cancelled" <?php if($b['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                            </select>
                        </td>
                        <td>
                            <select name="payment_status">
                                <option value="pending" <?php if($b['payment_status']=='pending') echo 'selected'; ?>>Pending</option>
                                <option value="paid" <?php if($b['payment_status']=='paid') echo 'selected'; ?>>Paid</option>
                                <option value="refunded" <?php if($b['payment_status']=='refunded') echo 'selected'; ?>>Refunded</option>
                            </select>
                        </td>
                        <td><button type="submit" name="update_booking">Update</button></td>
                    </form>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php elseif ($selected_user_id): ?>
        <p>No bookings found for this user.</p>
    <?php endif; ?>
</div>
</body>
</html>
