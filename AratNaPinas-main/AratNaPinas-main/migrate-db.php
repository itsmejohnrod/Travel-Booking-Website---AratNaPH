<?php
/**
 * Migrate Database
 * Add user_type column to users table if it doesn't exist
 */

require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

if ($conn) {
    try {
        // Check if user_type column exists
        $stmt = $conn->prepare("SHOW COLUMNS FROM users LIKE 'user_type'");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            // Add user_type column
            $conn->exec("ALTER TABLE users ADD COLUMN user_type ENUM('admin', 'user') DEFAULT 'user' AFTER address");
            echo 'Column user_type added to users table.<br>';
        } else {
            echo 'Column user_type already exists.<br>';
        }

        // Update admin user to have admin type
        $stmt = $conn->prepare("UPDATE users SET user_type = 'admin' WHERE id = 1");
        $stmt->execute();
        echo 'Admin user updated with user_type = admin.<br>';

    } catch(PDOException $e) {
        echo 'Error: ' . $e->getMessage();
    }
} else {
    echo 'Database connection failed.';
}
?>
