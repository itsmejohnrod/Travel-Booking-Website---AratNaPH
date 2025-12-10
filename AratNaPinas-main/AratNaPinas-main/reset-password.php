<?php
session_start();
require_once 'config/database.php';

$message = '';
$show_form = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $message = "Passwords do not match!";
    } else {
        try {
            $database = new Database();
            $conn = $database->getConnection();

            // Check if email exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Update password securely
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
                $update->execute([$hashed_password, $email]);

                $message = "Password updated successfully! You can now <a href='sign-in.php'>Sign In</a>.";
                $show_form = false;
            } else {
                $message = "Email not found in our system!";
            }
        } catch (PDOException $e) {
            $message = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password</title>
<link rel="stylesheet" href="style/style.css">
<style>
body { font-family: Arial, sans-serif; background: #e9f3f9; margin: 0; color: #333; }
header { background: #d9eaf1; padding: 10px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ccc; }
header .logo img { height: 60px; display: block; }
header nav a { margin: 0 10px; text-decoration: none; color: #333; font-weight: bold; padding: 6px 12px; border-radius: 20px; }
header nav a:hover { background: #e0e0e0; }
.auth-links a { margin-left: 20px; text-decoration: none; font-weight: bold; color: #000; }
.auth-links a:hover { text-decoration: underline; }
.reset-container { max-width: 400px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.reset-container h2 { text-align: center; margin-bottom: 20px; }
.reset-container label { display: block; margin-bottom: 6px; font-weight: bold; }
.reset-container input { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 5px; }
.reset-container button { width: 100%; padding: 10px; background: #007BFF; color: #fff; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
.reset-container button:hover { background: #0056b3; }
.reset-container .message { text-align: center; margin-bottom: 16px; color: #dc3545; }
.reset-container .signin-link { text-align: center; margin-top: 10px; }
.reset-container .signin-link a { color: #007BFF; text-decoration: none; }
.reset-container .signin-link a:hover { text-decoration: underline; }
</style>
</head>
<body>

<!-- Navbar -->
<header>
    <a href="index.php" class="logo"><img src="images/Logo.png" alt="AratNaPH Logo"></a>
    <nav>
        <a href="destination.php">Destinations</a>
        <a href="hotel.php">Hotels</a>
        <a href="packages.php">Packages</a>
        <a href="about-us.php">About Us</a>
        <a href="contact.php">Contact</a>
    </nav>
    <div class="auth-links">
        <a href="sign-in.php">Sign In</a> | <a href="book-now.php">Book Now</a>
    </div>
</header>

<!-- Reset Password Form -->
<div class="reset-container">
    <h2>Reset Password</h2>
    <?php if ($message) echo "<div class='message'>$message</div>"; ?>
    <?php if ($show_form): ?>
    <form method="POST" action="">
        <label for="email">Registered Email</label>
        <input type="email" name="email" id="email" required>

        <label for="new_password">New Password</label>
        <input type="password" name="new_password" id="new_password" required>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" required>

        <button type="submit">Update Password</button>
    </form>
    <div class="signin-link">
        Remembered your password? <a href="sign-in.php">Sign In</a>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
