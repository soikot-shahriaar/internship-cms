<?php
/**
 * Common utility functions for Internship CMS
 */

require_once 'config.php';
require_once 'security.php';

/**
 * Sanitize input data (enhanced version)
 */
function sanitize($input, $type = 'string') {
    return Security::sanitizeInput($input, $type);
}

/**
 * Hash password (enhanced)
 */
function hashPassword($password) {
    return Security::hashPassword($password);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return Security::verifyPassword($password, $hash);
}

/**
 * Validate email address
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate URL
 */
function isValidURL($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    if ($amount == 0) {
        return 'Unpaid';
    }
    return '₹' . number_format($amount, 0);
}

/**
 * Format date
 */
function formatDate($date) {
    if (empty($date) || $date == '0000-00-00') {
        return 'Not specified';
    }
    return date('M j, Y', strtotime($date));
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Set flash message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Redirect to URL
 */
function redirect($url) {
    // Prevent header injection
    $url = str_replace(["\r", "\n"], '', $url);
    header('Location: ' . $url);
    exit();
}

/**
 * Check if user is logged in (enhanced with security)
 */
function isLoggedIn() {
    if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
        return false;
    }
    
    // Check session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 3600)) {
        session_destroy();
        return false;
    }
    
    $_SESSION['last_activity'] = time();
    return true;
}

/**
 * Require login (enhanced with security logging)
 */
function requireLogin() {
    if (!isLoggedIn()) {
        Security::logSecurityEvent('unauthorized_access_attempt', [
            'requested_url' => $_SERVER['REQUEST_URI'] ?? '',
            'session_data' => array_keys($_SESSION)
        ]);
        setFlashMessage('error', 'Please log in to access this page.');
        redirect('login.php');
    }
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    return Security::generateCSRFToken();
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return Security::verifyCSRFToken($token);
}

/**
 * Get CSRF token field
 */
function getCSRFTokenField() {
    return Security::getCSRFTokenField();
}

/**
 * Get pagination data
 */
function getPaginationData($currentPage, $totalItems, $itemsPerPage) {
    $totalPages = ceil($totalItems / $itemsPerPage);
    
    return [
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'total_items' => $totalItems,
        'items_per_page' => $itemsPerPage,
        'has_previous' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages,
        'start_item' => (($currentPage - 1) * $itemsPerPage) + 1,
        'end_item' => min($currentPage * $itemsPerPage, $totalItems)
    ];
}

/**
 * Generate breadcrumb navigation
 */
function generateBreadcrumb($items) {
    $html = '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
    
    foreach ($items as $index => $item) {
        $isLast = ($index === count($items) - 1);
        
        if ($isLast) {
            $html .= '<li class="breadcrumb-item active" aria-current="page">' . htmlspecialchars($item['title']) . '</li>';
        } else {
            $html .= '<li class="breadcrumb-item"><a href="' . htmlspecialchars($item['url']) . '">' . htmlspecialchars($item['title']) . '</a></li>';
        }
    }
    
    $html .= '</ol></nav>';
    return $html;
}

/**
 * Validate form with CSRF protection
 */
function validateForm($rules, $data = null) {
    if ($data === null) {
        $data = $_POST;
    }
    
    // Check CSRF token for POST requests
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($data['csrf_token']) || !Security::verifyCSRFToken($data['csrf_token'])) {
            Security::logSecurityEvent('csrf_token_mismatch', [
                'provided_token' => $data['csrf_token'] ?? 'none',
                'expected_token' => $_SESSION['csrf_token'] ?? 'none'
            ]);
            return ['csrf_token' => ['Invalid security token. Please try again.']];
        }
    }
    
    // Sanitize data
    $sanitizedData = [];
    foreach ($data as $key => $value) {
        if ($key !== 'csrf_token') {
            $sanitizedData[$key] = sanitize($value);
        }
    }
    
    // Check for suspicious activity
    foreach ($sanitizedData as $key => $value) {
        if (Security::detectSuspiciousActivity($value)) {
            Security::logSecurityEvent('suspicious_form_input', [
                'field' => $key,
                'value' => $value
            ]);
            return [$key => ['Invalid input detected.']];
        }
    }
    
    // Validate using security class
    return Security::validateInput($sanitizedData, $rules);
}

/**
 * Generate secure random string
 */
function generateRandomString($length = 32) {
    return Security::generateToken($length);
}

/**
 * Log admin action
 */
function logAdminAction($action, $details = []) {
    if (isLoggedIn()) {
        $details['admin_id'] = $_SESSION['admin_id'];
        $details['admin_username'] = $_SESSION['admin_username'];
    }
    
    Security::logSecurityEvent('admin_action', array_merge(['action' => $action], $details));
}

/**
 * Check rate limit for actions
 */
function checkRateLimit($action, $limit = 5, $window = 300) {
    return Security::checkRateLimit($action, $limit, $window);
}

/**
 * Escape output for HTML
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Clean and validate file upload
 */
function validateFileUpload($file, $allowedTypes = [], $maxSize = 2097152) { // 2MB default
    $errors = [];
    
    if (!isset($file['error']) || is_array($file['error'])) {
        $errors[] = 'Invalid file upload.';
        return $errors;
    }
    
    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            $errors[] = 'No file was uploaded.';
            return $errors;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $errors[] = 'File is too large.';
            return $errors;
        default:
            $errors[] = 'Unknown file upload error.';
            return $errors;
    }
    
    if ($file['size'] > $maxSize) {
        $errors[] = 'File size exceeds maximum allowed size.';
    }
    
    if (!empty($allowedTypes)) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        
        if (!in_array($mimeType, $allowedTypes)) {
            $errors[] = 'File type not allowed.';
        }
    }
    
    return $errors;
}

/**
 * Get client information for logging
 */
function getClientInfo() {
    return [
        'ip' => Security::getClientIP(),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
        'referer' => $_SERVER['HTTP_REFERER'] ?? '',
        'timestamp' => date('Y-m-d H:i:s')
    ];
}

/**
 * Create logs directory if it doesn't exist
 */
function ensureLogsDirectory() {
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
}

// Initialize logs directory
ensureLogsDirectory();
?>

