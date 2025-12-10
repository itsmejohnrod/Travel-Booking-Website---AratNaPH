<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact | AratNaPH</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
<link rel="stylesheet" href="style/contact.css" />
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
        <a href="contact.php" class="active">Contact</a>
    </nav>

    <div class="auth-links">
        <?php echo get_auth_link(); ?> | <a href="book-now.php">Book Now</a>
    </div>
</header>

<h1>Get In Touch</h1>
<p class="subtitle">We're here to help with your booking, questions, and feedback!</p>

<div class="contact-options">
    <div class="contact-box">
        <i class="fas fa-phone-alt"></i>
        <h3>Call Us</h3>
        <p>+63 912 345 6789<br>Mon-Fri, 9am - 5pm</p>
    </div>

    <div class="contact-box">
        <i class="fas fa-envelope"></i>
        <h3>Email Us</h3>
        <p>support@aratnaph.com<br>24 hours response</p>
    </div>

    <div class="contact-box">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Visit Us</h3>
        <p>123 Street St.<br>Quezon City, Philippines</p>
    </div>
</div>

<div class="message-box">
    <h2>Send Us a Message</h2>
    <form id="contact-form">
        <div class="name-row">
            <input type="text" placeholder="First Name" name="firstName" id="contact-firstname" required>
            <input type="text" placeholder="Last Name" name="lastName" id="contact-lastname" required>
        </div>
        <input type="email" placeholder="Email" name="email" id="contact-email" required>
        <input type="text" placeholder="Phone Number" name="phoneNumber" id="contact-phone">
        <textarea rows="5" placeholder="Message" name="message" id="contact-message" required></textarea>
        <button type="submit">Send Message</button>
        <div id="contact-status" style="margin-top: 15px; padding: 10px; display: none;"></div>
    </form>
</div>

<script>
document.getElementById('contact-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const statusDiv = document.getElementById('contact-status');
    statusDiv.style.display = 'block';
    statusDiv.textContent = 'Sending message...';
    statusDiv.style.color = '#333';

    const formData = {
        first_name: document.getElementById('contact-firstname').value,
        last_name: document.getElementById('contact-lastname').value,
        email: document.getElementById('contact-email').value,
        phone: document.getElementById('contact-phone').value,
        message: document.getElementById('contact-message').value
    };

    try {
        const response = await fetch('backend/process_contact.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });
        const result = await response.json();

        if (result.success) {
            statusDiv.textContent = 'Message sent successfully! We will get back to you soon.';
            statusDiv.style.color = '#28a745';
            document.getElementById('contact-form').reset();
        } else {
            statusDiv.textContent = 'Error: ' + result.message;
            statusDiv.style.color = '#dc3545';
        }
    } catch (error) {
        statusDiv.textContent = 'Error: Failed to send message';
        statusDiv.style.color = '#dc3545';
        console.error('Contact form error:', error);
    }
});
</script>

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

