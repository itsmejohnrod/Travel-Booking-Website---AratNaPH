
?>
<?php
/**
 * Get User Bookings - Direct SQL Implementation
 * Retrieves bookings for a specific user
 */

require_once '../config/database.php';

header('Content-Type: application/json');

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'User ID is required']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT b.*, h.name as hotel_name, t.name as tour_name, hr.room_type
                           FROM bookings b
                           LEFT JOIN hotels h ON b.hotel_id = h.id
                           LEFT JOIN tours t ON b.tour_id = t.id
                           LEFT JOIN hotel_rooms hr ON b.room_id = hr.id
                           WHERE b.user_id = ?
                           ORDER BY b.created_at DESC");
    $stmt->execute([$user_id]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'bookings' => $bookings]);

} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conn = null;



