
?>
<?php
/**
 * Process Booking - Direct SQL Implementation
 * Handles hotel and tour bookings
 */

require_once '../config/database.php';

header('Content-Type: application/json');

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $user_id = isset($data['user_id']) ? intval($data['user_id']) : null;
    $booking_type = isset($data['booking_type']) ? $data['booking_type'] : '';
    $hotel_id = isset($data['hotel_id']) ? intval($data['hotel_id']) : null;
    $tour_id = isset($data['tour_id']) ? intval($data['tour_id']) : null;
    $room_id = isset($data['room_id']) ? intval($data['room_id']) : null;
    $check_in = isset($data['check_in']) ? $data['check_in'] : null;
    $check_out = isset($data['check_out']) ? $data['check_out'] : null;
    $travel_date = isset($data['travel_date']) ? $data['travel_date'] : null;
    $guests = isset($data['guests']) ? intval($data['guests']) : 1;
    $total_price = isset($data['total_price']) ? floatval($data['total_price']) : 0;

    try {
        if ($booking_type === 'hotel') {
            $stmt = $conn->prepare("INSERT INTO bookings (user_id, booking_type, hotel_id, room_id, check_in_date, check_out_date, guests, total_price, status, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending')");
            $stmt->execute([$user_id, $booking_type, $hotel_id, $room_id, $check_in, $check_out, $guests, $total_price]);
        } else if ($booking_type === 'tour') {
            $stmt = $conn->prepare("INSERT INTO bookings (user_id, booking_type, tour_id, travel_date, guests, total_price, status, payment_status) VALUES (?, ?, ?, ?, ?, ?, 'pending', 'pending')");
            $stmt->execute([$user_id, $booking_type, $tour_id, $travel_date, $guests, $total_price]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid booking type']);
            exit;
        }

        $booking_id = $conn->lastInsertId();
        echo json_encode(['success' => true, 'message' => 'Booking created successfully', 'booking_id' => $booking_id]);

    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn = null;



