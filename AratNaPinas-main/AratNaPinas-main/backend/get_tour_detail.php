<?php
/**
 * Get Tour Detail - Direct SQL Implementation
 * Retrieves detailed information about a specific tour
 */

require_once '../config/database.php';

header('Content-Type: application/json');

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$tour_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$tour_id) {
    echo json_encode(['success' => false, 'message' => 'Tour ID is required']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM tours WHERE id = ?");
    $stmt->execute([$tour_id]);
    $tour = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tour) {
        echo json_encode(['success' => false, 'message' => 'Tour not found']);
        exit;
    }

    // Normalize image path from DB
    $img = isset($tour['image']) ? trim($tour['image']) : '';
    if ($img) {
        if (strpos($img, '/') === 0 || strpos($img, 'http') === 0) {
            $tour['image'] = $img;
        } else {
            $tour['image'] = '/aratnaph/images/' . $img;
        }
    } else {
        $tour['image'] = '/aratnaph/images/placeholder.svg';
    }
    $tour['images'] = [$tour['image']];

    if ($tour['inclusions']) {
        $tour['inclusions'] = json_decode($tour['inclusions'], true);
    }

    if ($tour['itinerary']) {
        $tour['itinerary'] = json_decode($tour['itinerary'], true);
    }

    echo json_encode(['success' => true, 'tour' => $tour]);

} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conn = null;
?>


