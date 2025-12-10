
?>
<?php
/**
 * Get Hotels - Direct SQL Implementation
 * Retrieves hotel listings
 */

require_once '../config/database.php';

header('Content-Type: application/json');

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    $city = isset($_GET['city']) ? $_GET['city'] : '';
    $min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
    $max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 999999;

    if ($city) {
        $stmt = $conn->prepare("SELECT * FROM hotels WHERE city = ? AND price_per_night >= ? AND price_per_night <= ? ORDER BY rating DESC, price_per_night ASC");
        $stmt->execute([$city, $min_price, $max_price]);
    } else {
        $stmt = $conn->prepare("SELECT * FROM hotels WHERE price_per_night >= ? AND price_per_night <= ? ORDER BY rating DESC, price_per_night ASC");
        $stmt->execute([$min_price, $max_price]);
    }

    $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($hotels as &$hotel) {
        $hotel_id = $hotel['id'];
        $rooms_stmt = $conn->prepare("SELECT * FROM hotel_rooms WHERE hotel_id = ?");
        $rooms_stmt->execute([$hotel_id]);
        $hotel['rooms'] = $rooms_stmt->fetchAll(PDO::FETCH_ASSOC);

        // Map database fields to frontend expectations
        // Prefer image from DB; if present, normalize to absolute path
        $img = isset($hotel['image']) ? trim($hotel['image']) : '';
        if ($img) {
            // If already absolute (starts with / or http), keep it; otherwise prefix images folder
            if (strpos($img, '/') === 0 || strpos($img, 'http') === 0) {
                $hotel['image'] = $img;
            } else {
                $hotel['image'] = '/aratnaph/images/' . $img;
            }
        } else {
            $hotel['image'] = '/aratnaph/images/placeholder.svg';
        }

        // images array (for gallery) - include main image at least
        $hotel['images'] = [$hotel['image']];

        $hotel['short'] = isset($hotel['description']) ? substr($hotel['description'], 0, 80) . '...' : '';
        $hotel['score'] = $hotel['rating']; // Alias for rating
        $hotel['detailsUrl'] = 'hotel-detail.php?id=' . $hotel['id'];
    }

    echo json_encode(['success' => true, 'hotels' => $hotels]);

} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conn = null;



