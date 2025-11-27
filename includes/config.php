<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'internship_cms');

// Site configuration
define('SITE_URL', 'http://localhost/internship-cms');
define('ADMIN_URL', SITE_URL . '/admin');

// Security settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('HASH_ALGO', 'sha256');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configure session settings BEFORE starting the session
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', SESSION_TIMEOUT);

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

