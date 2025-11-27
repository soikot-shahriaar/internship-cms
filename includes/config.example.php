<?php
/**
 * Configuration Template for Internship CMS
 * Copy this file to config.php and update with your settings
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'internship_cms');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_URL', 'http://your-domain.com');
define('SITE_NAME', 'Internship Portal');
define('SITE_DESCRIPTION', 'Find the best internship opportunities from top companies');

// Security Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes in seconds
define('CSRF_TOKEN_EXPIRE', 3600); // 1 hour in seconds

// Email Configuration (for future features)
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your_email@example.com');
define('SMTP_PASSWORD', 'your_email_password');
define('SMTP_ENCRYPTION', 'tls');

// File Upload Configuration
define('MAX_UPLOAD_SIZE', 2097152); // 2MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Pagination Configuration
define('ITEMS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Cache Configuration
define('CACHE_ENABLED', false);
define('CACHE_DURATION', 3600); // 1 hour in seconds
define('CACHE_PATH', __DIR__ . '/../cache/');

// Debug Configuration
define('DEBUG_MODE', false);
define('LOG_ERRORS', true);
define('LOG_SECURITY_EVENTS', true);

// Timezone Configuration
date_default_timezone_set('Asia/Kolkata');

// Start session with secure settings
if (session_status() === PHP_SESSION_NONE) {
    // Configure session settings
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
    ini_set('session.cookie_samesite', 'Strict');
    ini_set('session.use_strict_mode', 1);
    ini_set('session.gc_maxlifetime', SESSION_TIMEOUT);
    
    session_start();
}

// Error reporting based on debug mode
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Set error log file
if (LOG_ERRORS) {
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/error.log');
}
?>

