<?php
require_once '../includes/config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

// Destroy the session
session_destroy();

// Clear any other cookies if set
setcookie('remember_me', '', time()-3600, '/');

// Ensure all output buffers are cleared
while (ob_get_level()) {
    ob_end_clean();
}

// Add debug message
error_log("Logout executed - Redirecting to index.php");

// Redirect with absolute path
header("Location: http://" . $_SERVER['HTTP_HOST'] . "/Jasain/index.php");
exit();