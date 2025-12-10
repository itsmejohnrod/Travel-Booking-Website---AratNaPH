
?>
<?php
/**
 * Process Contact Form - Direct SQL Implementation
 * Handles contact form submissions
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

    $first_name = isset($data['first_name']) ? trim($data['first_name']) : '';
    $last_name = isset($data['last_name']) ? trim($data['last_name']) : '';
    $email = isset($data['email']) ? trim($data['email']) : '';
    $phone = isset($data['phone']) ? trim($data['phone']) : '';
    $message = isset($data['message']) ? trim($data['message']) : '';

    if (empty($first_name) || empty($last_name) || empty($email) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO contact_messages (first_name, last_name, email, phone, message, status) VALUES (?, ?, ?, ?, ?, 'new')");
        $stmt->execute([$first_name, $last_name, $email, $phone, $message]);

        $message_id = $conn->lastInsertId();
        echo json_encode(['success' => true, 'message' => 'Contact message submitted successfully', 'message_id' => $message_id]);

    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn = null;



