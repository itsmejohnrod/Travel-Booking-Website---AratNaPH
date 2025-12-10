
?>
<?php
/**
 * Get Tours - Direct SQL Implementation
 * Retrieves tour/package listings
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
    $destination = isset($_GET['destination']) ? $_GET['destination'] : '';
    $min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
    $max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 999999;

    if ($destination) {
        $stmt = $conn->prepare("SELECT * FROM tours WHERE destination = ? AND price >= ? AND price <= ? ORDER BY rating DESC, price ASC");
        $stmt->execute([$destination, $min_price, $max_price]);
    } else {
        $stmt = $conn->prepare("SELECT * FROM tours WHERE price >= ? AND price <= ? ORDER BY rating DESC, price ASC");
        $stmt->execute([$min_price, $max_price]);
    }

    $tours = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($tours as &$tour) {
        // Map database fields to frontend expectations
        $tour['title'] = $tour['name'];
        $tour['duration'] = $tour['duration_days'] . 'D/' . $tour['duration_nights'] . 'N';

        // Prefer image from DB; normalize to absolute path if needed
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

        $tour['detailsUrl'] = 'tour-detail-' . strtolower(str_replace(' ', '-', $tour['destination'])) . '.php?id=' . $tour['id'];

        if ($tour['inclusions']) {
            $tour['inclusions'] = json_decode($tour['inclusions'], true);
        }
    }

    echo json_encode(['success' => true, 'tours' => $tours]);

} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conn = null;



