<?php
// Common functions

// Function to sanitize input data (for display, not passwords)
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Function to show error/success messages
function showMessage($message, $type = 'success') {
    $class = ($type == 'error') ? 'alert-danger' : 'alert-success';
    echo '<div class="alert ' . $class . '" role="alert">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</div>';
}

// Function to redirect to a page
function redirect($page) {
    header("Location: $page");
    exit();
}

// Generate CSRF token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

// Get CSRF token input field
function csrf_token_field() {
    $token = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

// Start secure session
function start_secure_session() {
    // Only configure if session hasn't started yet
    if (session_status() === PHP_SESSION_NONE) {
        // Set session cookie parameters BEFORE starting session
        $cookieParams = [
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
            'httponly' => true,
            'samesite' => 'Strict'
        ];
        
        session_set_cookie_params($cookieParams);
        
        // Set session configuration BEFORE starting session
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        
        session_start();
        
        // Initialize session timestamps on first start
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        }
        if (!isset($_SESSION['last_activity'])) {
            $_SESSION['last_activity'] = time();
        }
    }
    
    // Regenerate session ID periodically to prevent fixation
    if (isset($_SESSION['created']) && (time() - $_SESSION['created'] > 1800)) {
        // Regenerate session every 30 minutes
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
    
    // Update last activity timestamp
    $_SESSION['last_activity'] = time();
    
    return true;
}

// Validate integer input
function validate_int($value) {
    return filter_var($value, FILTER_VALIDATE_INT) !== false;
}

// Log errors securely (don't expose to users)
function log_error($message) {
    error_log(date('[Y-m-d H:i:s] ') . $message . PHP_EOL, 3, __DIR__ . '/../logs/error.log');
}
?>