<?php
/**
 * User Session Check & Navbar Helper
 * Include this at the top of pages to manage user sessions
 */

session_start();

// Get logged-in user from session or cookie
$logged_in_user = null;

if (isset($_SESSION['user_id'])) {
    $logged_in_user = [
        'id' => $_SESSION['user_id'],
        'first_name' => $_SESSION['user_first_name'] ?? '',
        'last_name' => $_SESSION['user_last_name'] ?? '',
        'email' => $_SESSION['user_email'] ?? ''
    ];
} elseif (!empty($_COOKIE['user_data'])) {
    $logged_in_user = json_decode($_COOKIE['user_data'], true);
}

/**
 * Returns HTML for authentication links in the navbar
 */
function get_auth_link() {
    global $logged_in_user;

    if ($logged_in_user) {
        $name = htmlspecialchars($logged_in_user['first_name'] . ' ' . $logged_in_user['last_name']);
        return <<<HTML
<span class="welcome-text">Welcome, {$name}!</span>
<a href="user-dashboard.php">My Dashboard</a>
<a href="user-logout.php">Log Out</a>
HTML;
    } else {
        return '<a href="sign-in.php">Sign In</a>';
    }
}

/**
 * Returns boolean whether user is logged in
 */
function is_user_logged_in() {
    global $logged_in_user;
    return $logged_in_user !== null;
}
?>
