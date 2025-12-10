
?>
<?php
/**
 * Check Hotel Availability - Direct SQL Implementation
 * Checks if a hotel room is available for given dates
 */

require_once '../config/database.php';

header('Content-Type: application/json');

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$room_id = isset($_GET['room_id']) ? intval($_GET['room_id']) : 0;
$check_in = isset($_GET['check_in']) ? $_GET['check_in'] : '';
$check_out = isset($_GET['check_out']) ? $_GET['check_out'] : '';

if (!$room_id || !$check_in || !$check_out) {
    echo json_encode(['success' => false, 'message' => 'Room ID, check-in, and check-out dates are required']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT COUNT(*) as count
                           FROM bookings
                           WHERE room_id = ?
                           AND status IN ('pending', 'confirmed')
                           AND ((check_in_date <= ? AND check_out_date > ?)
                           OR (check_in_date < ? AND check_out_date >= ?)
                           OR (check_in_date >= ? AND check_out_date <= ?))");
    $stmt->execute([$room_id, $check_in, $check_in, $check_out, $check_out, $check_in, $check_out]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $is_available = $result['count'] == 0;

    echo json_encode(['success' => true, 'available' => $is_available]);

} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conn = null;



