<?php
/**
 * Create Admin Account - One-Time Setup Script
 * Creates default admin account for system initialization
 * Usage: Visit http://localhost/aratnaph/create-admin.php in browser
 */

require_once 'config/database.php';

// Admin credentials
define('ADMIN_EMAIL', 'admin@aratnaph.com');
define('ADMIN_PASSWORD', 'admin123');
define('ADMIN_NAME', ['first' => 'Ralph', 'last' => 'Binua']);

try {
    $database = new Database();
    $conn = $database->getConnection();

    if (!$conn) {
        throw new Exception('Database connection failed');
    }

    // Check if admin already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND user_type = 'admin'");
    $stmt->execute([ADMIN_EMAIL]);

    if ($stmt->fetch()) {
        echo '<div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 4px; margin: 20px;">';
        echo '<strong>ℹ️ Admin Account Already Exists</strong><br>';
        echo 'Email: ' . htmlspecialchars(ADMIN_EMAIL) . '<br>';
        echo '<a href="admin-login.php">Go to Admin Login</a>';
        echo '</div>';
    } else {
        // Create admin account
        $password_hash = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("
            INSERT INTO users (email, password_hash, first_name, last_name, phone, address, user_type)
            VALUES (?, ?, ?, ?, ?, ?, 'admin')
        ");
        $stmt->execute([
            ADMIN_EMAIL,
            $password_hash,
            ADMIN_NAME['first'],
            ADMIN_NAME['last'],
            '+63 912 345 6789',
            'Manila, Philippines'
        ]);

        echo '<div style="padding: 20px; background: #d4edda; border: 1px solid #28a745; border-radius: 4px; margin: 20px;">';
        echo '<strong>✓ Admin Account Created Successfully!</strong><br>';
        echo 'Email: ' . htmlspecialchars(ADMIN_EMAIL) . '<br>';
        echo 'Password: ' . htmlspecialchars(ADMIN_PASSWORD) . '<br>';
        echo '<br><a href="admin-login.php" style="color: #28a745; text-decoration: none; font-weight: bold;">→ Go to Admin Login</a>';
        echo '</div>';
    }

    $conn = null;

} catch(Exception $e) {
    echo '<div style="padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; margin: 20px;">';
    echo '<strong>✗ Error: ' . htmlspecialchars($e->getMessage()) . '</strong>';
    echo '</div>';
}
