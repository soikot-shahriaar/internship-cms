<?php
/**
 * Security Utilities for Internship CMS
 * Provides comprehensive security functions for input validation, CSRF protection, and more
 */

class Security {
    
    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token
     */
    public static function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Generate CSRF token input field
     */
    public static function getCSRFTokenField() {
        $token = self::generateCSRFToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }
    
    /**
     * Sanitize input data
     */
    public static function sanitizeInput($input, $type = 'string') {
        if (is_array($input)) {
            return array_map(function($item) use ($type) {
                return self::sanitizeInput($item, $type);
            }, $input);
        }
        
        // Remove null bytes
        $input = str_replace(chr(0), '', $input);
        
        switch ($type) {
            case 'email':
                return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
            
            case 'url':
                return filter_var(trim($input), FILTER_SANITIZE_URL);
            
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
            
            case 'float':
                return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            
            case 'html':
                // Allow basic HTML tags
                return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
            
            case 'string':
            default:
                return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
        }
    }
    
    /**
     * Validate input data
     */
    public static function validateInput($input, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $fieldRules) {
            $value = $input[$field] ?? '';
            
            foreach ($fieldRules as $rule => $ruleValue) {
                switch ($rule) {
                    case 'required':
                        if ($ruleValue && empty($value)) {
                            $errors[$field][] = ucfirst($field) . ' is required.';
                        }
                        break;
                    
                    case 'min_length':
                        if (strlen($value) < $ruleValue) {
                            $errors[$field][] = ucfirst($field) . ' must be at least ' . $ruleValue . ' characters.';
                        }
                        break;
                    
                    case 'max_length':
                        if (strlen($value) > $ruleValue) {
                            $errors[$field][] = ucfirst($field) . ' must not exceed ' . $ruleValue . ' characters.';
                        }
                        break;
                    
                    case 'email':
                        if ($ruleValue && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field][] = ucfirst($field) . ' must be a valid email address.';
                        }
                        break;
                    
                    case 'url':
                        if ($ruleValue && !empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
                            $errors[$field][] = ucfirst($field) . ' must be a valid URL.';
                        }
                        break;
                    
                    case 'numeric':
                        if ($ruleValue && !empty($value) && !is_numeric($value)) {
                            $errors[$field][] = ucfirst($field) . ' must be a number.';
                        }
                        break;
                    
                    case 'min_value':
                        if (is_numeric($value) && $value < $ruleValue) {
                            $errors[$field][] = ucfirst($field) . ' must be at least ' . $ruleValue . '.';
                        }
                        break;
                    
                    case 'max_value':
                        if (is_numeric($value) && $value > $ruleValue) {
                            $errors[$field][] = ucfirst($field) . ' must not exceed ' . $ruleValue . '.';
                        }
                        break;
                    
                    case 'in':
                        if (!empty($value) && !in_array($value, $ruleValue)) {
                            $errors[$field][] = ucfirst($field) . ' contains an invalid value.';
                        }
                        break;
                    
                    case 'regex':
                        if (!empty($value) && !preg_match($ruleValue, $value)) {
                            $errors[$field][] = ucfirst($field) . ' format is invalid.';
                        }
                        break;
                    
                    case 'date':
                        if ($ruleValue && !empty($value)) {
                            $date = DateTime::createFromFormat('Y-m-d', $value);
                            if (!$date || $date->format('Y-m-d') !== $value) {
                                $errors[$field][] = ucfirst($field) . ' must be a valid date (YYYY-MM-DD).';
                            }
                        }
                        break;
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Rate limiting
     */
    public static function checkRateLimit($action, $limit = 5, $window = 300) {
        $ip = self::getClientIP();
        $key = 'rate_limit_' . $action . '_' . md5($ip);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [];
        }
        
        $now = time();
        $attempts = $_SESSION[$key];
        
        // Remove old attempts outside the window
        $attempts = array_filter($attempts, function($timestamp) use ($now, $window) {
            return ($now - $timestamp) < $window;
        });
        
        if (count($attempts) >= $limit) {
            return false;
        }
        
        // Add current attempt
        $attempts[] = $now;
        $_SESSION[$key] = $attempts;
        
        return true;
    }
    
    /**
     * Get client IP address
     */
    public static function getClientIP() {
        $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    /**
     * Secure password hashing
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536, // 64 MB
            'time_cost' => 4,       // 4 iterations
            'threads' => 3,         // 3 threads
        ]);
    }
    
    /**
     * Verify password
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Generate secure random token
     */
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Secure session configuration
     * Note: Session configuration is now handled in config.php before session_start()
     */
    public static function configureSession() {
        // Session configuration moved to config.php to avoid ini_set warnings
        // This method is kept for backward compatibility but does nothing
        
        // Regenerate session ID periodically
        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
        } elseif (time() - $_SESSION['last_regeneration'] > 300) { // 5 minutes
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }
    
    /**
     * Log security events
     */
    public static function logSecurityEvent($event, $details = []) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'ip' => self::getClientIP(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'event' => $event,
            'details' => $details
        ];
        
        $logFile = __DIR__ . '/../logs/security.log';
        $logDir = dirname($logFile);
        
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($logFile, json_encode($logEntry) . "\n", FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Check for suspicious activity
     */
    public static function detectSuspiciousActivity($input) {
        $suspiciousPatterns = [
            '/(<script|javascript:|vbscript:|onload=|onerror=)/i', // XSS attempts
            '/(union|select|insert|update|delete|drop|create|alter)/i', // SQL injection
            '/(\.\.|\/etc\/|\/proc\/|\/var\/)/i', // Path traversal
            '/(eval\(|exec\(|system\(|shell_exec)/i', // Code injection
        ];
        
        foreach ($suspiciousPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                self::logSecurityEvent('suspicious_input', ['input' => $input, 'pattern' => $pattern]);
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Sanitize filename for uploads
     */
    public static function sanitizeFilename($filename) {
        // Remove any path information
        $filename = basename($filename);
        
        // Remove special characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
        
        // Limit length
        if (strlen($filename) > 255) {
            $filename = substr($filename, 0, 255);
        }
        
        return $filename;
    }
    
    /**
     * Check if request is from allowed origin
     */
    public static function checkOrigin($allowedOrigins = []) {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        
        if (empty($allowedOrigins)) {
            return true; // Allow all if no restrictions
        }
        
        return in_array($origin, $allowedOrigins);
    }
    
    /**
     * Add security headers
     */
    public static function addSecurityHeaders() {
        // Prevent clickjacking
        header('X-Frame-Options: DENY');
        
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // Enable XSS protection
        header('X-XSS-Protection: 1; mode=block');
        
        // Strict transport security (if HTTPS)
        if (isset($_SERVER['HTTPS'])) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
        
        // Content Security Policy
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:;");
        
        // Referrer policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}

// Initialize security configuration
Security::addSecurityHeaders();
?>

