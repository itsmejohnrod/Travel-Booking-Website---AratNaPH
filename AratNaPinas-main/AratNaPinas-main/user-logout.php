<?php
/**
 * User Logout
 * Destroys user session and redirects
 */

session_start();
session_destroy();

// Clear user cookie
setcookie('user_data', '', time() - 3600, '/');

// Redirect to home
header('Location: index.php');
exit;
?>
