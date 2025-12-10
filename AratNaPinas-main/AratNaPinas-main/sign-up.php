<?php
require_once 'includes/auth.php';
/**
 * Sign Up Page - PHP Version
 * User registration form with backend validation
 */

require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All required fields must be filled.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        // Check if email already exists
        $database = new Database();
        $conn = $database->getConnection();

        if ($conn) {
            try {
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);

                if ($stmt->fetch()) {
                    $error = 'Email already registered. Please use a different email.';
                } else {
                    // Insert new user
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO users (email, password_hash, first_name, last_name, phone, address, user_type) VALUES (?, ?, ?, ?, ?, ?, 'user')");
                    $stmt->execute([$email, $password_hash, $first_name, $last_name, $phone, $address]);

                    $success = 'Registration successful! You can now <a href="sign-in.php">log in</a>.';
                }
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        } else {
            $error = 'Database connection failed.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - AratNaPH</title>
    <link rel="stylesheet" href="style/admin.css">
</head>
<body>
<header>
    <a href="index.php" class="logo">
        <img src="images/Logo.png" alt="AratNaPH Logo">
    </a>
    <nav>
        <a href="destination.php">Destinations</a>
        <a href="hotel.php">Hotels</a>
        <a href="packages.php">Packages</a>
        <a href="about-us.php">About Us</a>
        <a href="contact.php">Contact</a>
    </nav>
    <div class="auth-links">
        <a href="sign-in.php">Sign In</a>
    </div>
</header>

<div class="form-container">
    <h2>Create Your Account</h2>
    <p>Join AratNaPH and start booking amazing travel experiences!</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="first_name">First Name *</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="last_name">Last Name *</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" required>
            <small style="color: #666; display: block; margin-top: 5px;">Minimum 6 characters</small>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password *</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>

        <button type="submit" class="submit-btn">Create Account</button>
    </form>

    <div class="form-footer">
        <p>Already have an account? <a href="sign-in.php">Sign In</a></p>
    </div>
</div>

<footer>
    <div class="footer-grid">
        <div>
            <strong>AratNaPH</strong>
            <p>Your trusted partner for discovering the beauty of the Philippines.</p>
        </div>
        <div>
            <h4>Quick Links</h4>
            <a href="destination.php">Destinations</a>
            <a href="hotel.php">Hotels</a>
            <a href="packages.php">Packages</a>
            <a href="book-now.php">Book Now</a>
        </div>
        <div>
            <h4>Support</h4>
            <a href="#">Help Center</a>
            <a href="contact.php">Contact Us</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
        </div>
        <div>
            <h4>Contact Info</h4>
            <p>📍 Manila, Philippines</p>
            <p>📞 +63 912 345 6789</p>
            <p>📧 support@aratnaph.com</p>
        </div>
    </div>
</footer>
</body>
</html>
