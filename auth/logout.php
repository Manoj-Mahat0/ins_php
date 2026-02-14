<?php
// Include functions
require_once '../includes/functions.php';

// Start session
start_secure_session();

// Unset all of the session variables
$_SESSION = array();

// Delete the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Redirect to login page
header("location: login.php?message=You have been logged out successfully.");
exit;
?>