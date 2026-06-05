<?php
/**
 * Session Manager Class
 * Handles secure session management
 */
class Session {
    
    private static $initialized = false;
    
    /**
     * Initialize Session
     */
    public static function init() {
        if (self::$initialized) return;
        
        if (session_status() === PHP_SESSION_ACTIVE) {
            self::$initialized = true;
            return;
        }
        
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.gc_maxlifetime', 3600);
        
        session_start();
        
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        } elseif (time() - $_SESSION['created'] > 1800) {
            session_regenerate_id(true);
            $_SESSION['created'] = time();
        }
        
        self::$initialized = true;
    }
    
    /**
     * Set session variable
     */
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    /**
     * Get session variable
     */
    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * Check if session variable exists
     */
    public static function has($key) {
        return isset($_SESSION[$key]);
    }
    
    /**
     * Remove session variable
     */
    public static function remove($key) {
        unset($_SESSION[$key]);
    }
    
    /**
     * Set flash message
     */
    public static function setFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
    
    /**
     * Get and clear flash message
     */
    public static function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
    
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Check if admin is logged in
     */
    public static function isAdmin() {
        return self::isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    /**
     * Require admin login
     */
    public static function requireAdmin() {
        if (!self::isAdmin()) {
            header('Location: /admin/login.php');
            exit;
        }
    }
    
    /**
     * Destroy session
     */
    public static function destroy() {
        $_SESSION = [];
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => '/',
                'httponly' => true,
            ]);
        }
        session_destroy();
        self::$initialized = false;
    }
    
    /**
     * Get current language
     */
    public static function getLanguage() {
        return $_SESSION['lang'] ?? 'en';
    }
    
    /**
     * Set language
     */
    public static function setLanguage($lang) {
        $_SESSION['lang'] = in_array($lang, ['en', 'ur']) ? $lang : 'en';
    }
    
    /**
     * Check if Urdu
     */
    public static function isUrdu() {
        return self::getLanguage() === 'ur';
    }
}
?>
