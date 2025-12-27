<?php
// Start session with security settings
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1); // Enable when using HTTPS
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');

session_start();

// Security: Regenerate session ID periodically
if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} else if (time() - $_SESSION['created'] > 1800) {
    // Regenerate session every 30 minutes
    session_regenerate_id(true);
    $_SESSION['created'] = time();
}

// Site URL - CHANGE THIS WHEN HOSTING
define('SITE_URL', 'http://localhost/accounting-company');
// For production, change to: define('SITE_URL', 'https://yourdomain.com');

// Paths
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Security: Disable error display in production
// IMPORTANT: Change these when going live!
if(strpos(SITE_URL, 'localhost') !== false) {
    // Development mode
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    // Production mode - HIDE ERRORS!
    ini_set('display_errors', 0);
    error_reporting(0);
    // Log errors instead
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../error.log');
}

// Include database
require_once 'database.php';
require_once 'functions.php';
?>