<?php
// Include functions for session management
require_once __DIR__ . '/../includes/functions.php';

// Ensure session is started (will not restart if already active)
start_secure_session();

// Check for session timeout
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    // Session expired
    session_unset();
    session_destroy();
    header("Location: ../auth/login.php?message=Session expired. Please login again.");
    exit();
}

// Check if user is logged in and session is valid
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    // Redirect to login page if not logged in
    header("Location: ../auth/login.php");
    exit();
}

// Validate session data integrity
if (!isset($_SESSION['user_email']) || !isset($_SESSION['user_name'])) {
    // Invalid session data
    session_unset();
    session_destroy();
    header("Location: ../auth/login.php?message=Invalid session. Please login again.");
    exit();
}
?>