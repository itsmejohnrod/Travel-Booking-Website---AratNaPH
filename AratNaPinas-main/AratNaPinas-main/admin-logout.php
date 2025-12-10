<?php
/**
 * Admin Logout
 * Destroys session and redirects to login
 */

session_start();
session_destroy();

// Redirect to admin login
header('Location: admin-login.php');
exit;
