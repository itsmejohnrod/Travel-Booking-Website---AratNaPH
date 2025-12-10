<?php
/**
 * Admin Login Page
 * Authentication for admin users
 */

session_start();

require_once 'config/database.php';

$error = '';
$success = '';

// If already logged in as admin, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: admin-dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        $database = new Database();
        $conn = $database->getConnection();

        if ($conn) {
            try {
                // Check if user is admin (id = 1 for now, or can add role column)
                $stmt = $conn->prepare("SELECT id, email, password_hash, first_name, last_name FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$user) {
                    $error = 'Invalid admin credentials.';
                } elseif (!password_verify($password, $user['password_hash'])) {
                    $error = 'Invalid admin credentials.';
                } else {
                    // Set session variables
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_name'] = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['admin_email'] = $user['email'];

                    // Redirect to admin dashboard
                    header('Location: admin-dashboard.php');
                    exit;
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
    <title>Admin Login - AratNaPH</title>
    <link rel="stylesheet" href="style/admin.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 60px auto;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .login-container h1 {
            text-align: center;
            color: #333;
            margin-top: 0;
        }

        .login-container .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">

<div class="login-container">
    <h1>Admin Portal</h1>
    <p class="subtitle">Sign in to access the admin dashboard</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="submit-btn">Sign In</button>
    </form>

    <div style="text-align: center; margin-top: 20px; color: #666; font-size: 12px;">
        <p>Default Admin Account:</p>
        <p><strong>Email:</strong> admin@aratnaph.com</p>
        <p><strong>Password:</strong> admin123</p>
    </div>
</div>

</body>
</html>
