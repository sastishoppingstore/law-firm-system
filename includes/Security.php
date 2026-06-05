<?php
/**
 * Security Helper Class
 * Handles CSRF, XSS protection, input sanitization, and password security
 */
class Security {
    
    /**
     * Generate CSRF Token
     */
    public static function generateToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['csrf_token_time'] = time();
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Validate CSRF Token
     */
    public static function validateToken($token) {
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        if (!hash_equals($_SESSION['csrf_token'], $token)) {
            return false;
        }
        // Token expires after 1 hour
        if (time() - $_SESSION['csrf_token_time'] > 3600) {
            return false;
        }
        return true;
    }
    
    /**
     * Get CSRF Token Field (HTML)
     */
    public static function csrfField() {
        $token = self::generateToken();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
    
    /**
     * Sanitize Input
     */
    public static function sanitize($data, $type = 'string') {
        switch ($type) {
            case 'email':
                return filter_var(trim($data), FILTER_SANITIZE_EMAIL);
            case 'url':
                return filter_var(trim($data), FILTER_SANITIZE_URL);
            case 'int':
                return filter_var($data, FILTER_VALIDATE_INT);
            case 'float':
                return filter_var($data, FILTER_VALIDATE_FLOAT);
            case 'html':
                // Allow specific HTML tags for content
                return strip_tags(trim($data), '<p><br><strong><em><ul><ol><li><h1><h2><h3><h4><blockquote>');
            default:
                return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
        }
    }
    
    /**
     * XSS Clean - Remove all HTML tags
     */
    public static function xssClean($data) {
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Hash Password
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    
    /**
     * Verify Password
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Generate Random String
     */
    public static function randomString($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }
    
    /**
     * Rate Limiting Check
     */
    public static function checkRateLimit($identifier, $maxAttempts = 5, $window = 900) {
        $key = 'rate_limit_' . md5($identifier);
        $now = time();
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['attempts' => 0, 'first_attempt' => $now];
        }
        
        $data = &$_SESSION[$key];
        
        // Reset if window has passed
        if ($now - $data['first_attempt'] > $window) {
            $data = ['attempts' => 0, 'first_attempt' => $now];
        }
        
        $data['attempts']++;
        
        return $data['attempts'] <= $maxAttempts;
    }
    
    /**
     * Secure Headers
     */
    public static function setSecureHeaders() {
        header("X-Frame-Options: DENY");
        header("X-Content-Type-Options: nosniff");
        header("X-XSS-Protection: 1; mode=block");
        header("Referrer-Policy: strict-origin-when-cross-origin");
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' cdn.jsdelivr.net cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' cdn.jsdelivr.net cdnjs.cloudflare.com fonts.googleapis.com; font-src 'self' fonts.gstatic.com cdnjs.cloudflare.com; img-src 'self' data: *;");
    }
    
    /**
     * Validate File Upload
     */
    public static function validateUpload($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], $maxSize = 5242880) {
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return ['valid' => false, 'error' => 'No file uploaded'];
        }
        
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowedTypes)) {
            return ['valid' => false, 'error' => 'Invalid file type'];
        }
        
        if ($file['size'] > $maxSize) {
            return ['valid' => false, 'error' => 'File too large'];
        }
        
        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $validMimes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        if (!in_array($mime, $validMimes)) {
            return ['valid' => false, 'error' => 'Invalid file content'];
        }
        
        return ['valid' => true, 'ext' => $ext];
    }
    
    /**
     * Encrypt sensitive data
     */
    public static function encrypt($data, $key = null) {
        if ($key === null) {
            $key = $_SESSION['csrf_token'] ?? 'default_key_change_this';
        }
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($data, 'AES-256-CBC', hash('sha256', $key, true), 0, $iv);
        return base64_encode($iv . $encrypted);
    }
    
    /**
     * Decrypt sensitive data
     */
    public static function decrypt($data, $key = null) {
        if ($key === null) {
            $key = $_SESSION['csrf_token'] ?? 'default_key_change_this';
        }
        $data = base64_decode($data);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        return openssl_decrypt($encrypted, 'AES-256-CBC', hash('sha256', $key, true), 0, $iv);
    }
}
?>
