
?>
<?php
/**
 * Get Hotel Detail - Direct SQL Implementation
 * Retrieves detailed information about a specific hotel
 */

require_once '../config/database.php';

header('Content-Type: application/json');

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$hotel_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$hotel_id) {
    echo json_encode(['success' => false, 'message' => 'Hotel ID is required']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM hotels WHERE id = ?");
    $stmt->execute([$hotel_id]);
    $hotel = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$hotel) {
        echo json_encode(['success' => false, 'message' => 'Hotel not found']);
        exit;
    }

    $rooms_stmt = $conn->prepare("SELECT * FROM hotel_rooms WHERE hotel_id = ?");
    $rooms_stmt->execute([$hotel_id]);
    $hotel['rooms'] = $rooms_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Normalize image path from DB
    $img = isset($hotel['image']) ? trim($hotel['image']) : '';
    if ($img) {
        if (strpos($img, '/') === 0 || strpos($img, 'http') === 0) {
            $hotel['image'] = $img;
        } else {
            $hotel['image'] = '/aratnaph/images/' . $img;
        }
    } else {
        $hotel['image'] = '/aratnaph/images/placeholder.svg';
    }
    $hotel['images'] = [$hotel['image']];

    if ($hotel['amenities']) {
        $hotel['amenities'] = json_decode($hotel['amenities'], true);
    }

    echo json_encode(['success' => true, 'hotel' => $hotel]);

} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conn = null;



