<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign In | AratNaPH</title>
    <link rel="stylesheet" href="style/sign-in.css" />
</head>
<body>

  <header>
    <a href="index.php" class="logo">
        <img src="images/Logo.png" alt="AratNaPH Logo">
    </a>

    <nav>
        <a href="destination.php" style="background:#fff; padding:6px 12px; border-radius:20px;">Destinations</a>
        <a href="hotel.php" style="background:#fff; padding:6px 12px; border-radius:20px;">Hotels</a>
        <a href="packages.php" style="background:#fff; padding:6px 12px; border-radius:20px;">Packages</a>
        <a href="about-us.php" style="background:#fff; padding:6px 12px; border-radius:20px;">About Us</a>
        <a href="contact.php" style="background:#fff; padding:6px 12px; border-radius:20px;">Contact</a>
    </nav>

    <div>
        <a href="sign-in.php">Sign In</a> | <a href="book-now.php">Book Now</a>
    </div>
</header>

  <section class="login-page">
    <div class="login-container">
      <img src="./images/Logo.png" alt="AratNaPH" class="login-logo" />
      <h2>AratNaPH</h2>
      <button class="google-login">Continue with Google</button>
      <p>or</p>
      <form id="login-form">
        <input type="email" id="login-email" placeholder="Email" required />
        <input type="password" id="login-password" placeholder="Password" required />
        <button type="submit" class="login-btn">Log In</button>
        <div id="login-status" style="margin-top: 10px; padding: 10px; display: none; font-size: 14px;"></div>
      </form>
      <div class="login-links">
        <a href="#">Use single-sign on</a> |
        <a href="reset-password.php">Reset Password</a>
      </div>
      <p class="signup-text">No Account? <a href="sign-up.php">Create one</a></p>
    </div>
  </section>

<script>
document.getElementById('login-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const statusDiv = document.getElementById('login-status');
    statusDiv.style.display = 'block';
    statusDiv.textContent = 'Logging in...';
    statusDiv.style.color = '#333';

    const formData = {
        email: document.getElementById('login-email').value,
        password: document.getElementById('login-password').value
    };

    try {
        const response = await fetch('backend/user_login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });
        const result = await response.json();

        if (result.success) {
            statusDiv.textContent = 'Login successful! Redirecting...';
            statusDiv.style.color = '#28a745';
            // Store user data in sessionStorage
            sessionStorage.setItem('user', JSON.stringify(result.user));
            // Redirect after short delay
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 1000);
        } else {
            statusDiv.textContent = 'Error: ' + result.message;
            statusDiv.style.color = '#dc3545';
        }
    } catch (error) {
        statusDiv.textContent = 'Error: Failed to login';
        statusDiv.style.color = '#dc3545';
        console.error('Login error:', error);
    }
});
</script>

</body>
</html>

