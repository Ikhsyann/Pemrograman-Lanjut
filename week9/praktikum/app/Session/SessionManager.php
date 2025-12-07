<?php
/**
 * WEEK 8: SESSION MANAGER
 * Handle all session operations
 */

class SessionManager {
    
    private static $sessionStarted = false;
    
    // Start session if not already started
    public static function start() {
        if (!self::$sessionStarted && session_status() === PHP_SESSION_NONE) {
            session_start();
            self::$sessionStarted = true;
        }
    }
    
    // Set session data
    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }
    
    // Get session data
    public static function get($key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }
    
    // Check if session key exists
    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }
    
    // Remove session key
    public static function remove($key) {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    // Destroy all session data
    public static function destroy() {
        self::start();
        session_unset();
        session_destroy();
        self::$sessionStarted = false;
    }
    
    // Flash message (set temporary message)
    public static function flash($key, $value) {
        self::start();
        $_SESSION['flash'][$key] = $value;
    }
    
    // Get and remove flash message
    public static function getFlash($key, $default = null) {
        self::start();
        if (isset($_SESSION['flash'][$key])) {
            $value = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $value;
        }
        return $default;
    }
    
    // Check if has flash message
    public static function hasFlash($key) {
        self::start();
        return isset($_SESSION['flash'][$key]);
    }
    
    // Regenerate session ID (security)
    public static function regenerate() {
        self::start();
        session_regenerate_id(true);
    }
    
    /**
     * AUTHENTICATION SPECIFIC METHODS
     */
    
    // Set authenticated user
    public static function setUser($user) {
        self::start();
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['login_time'] = time();
        
        // Regenerate session ID untuk keamanan
        self::regenerate();
    }
    
    // Get authenticated user data
    public static function getUser() {
        self::start();
        if (self::isAuthenticated()) {
            return [
                'id_user' => $_SESSION['user_id'] ?? null,
                'username' => $_SESSION['username'] ?? null,
                'nama_lengkap' => $_SESSION['nama_lengkap'] ?? null,
                'role' => $_SESSION['role'] ?? null,
                'email' => $_SESSION['email'] ?? null,
                'login_time' => $_SESSION['login_time'] ?? null,
            ];
        }
        return null;
    }
    
    // Check if user is authenticated
    public static function isAuthenticated() {
        self::start();
        return isset($_SESSION['user_id']) && isset($_SESSION['role']);
    }
    
    // Get user role
    public static function getRole() {
        self::start();
        return $_SESSION['role'] ?? null;
    }
    
    // Get user ID
    public static function getUserId() {
        self::start();
        return $_SESSION['user_id'] ?? null;
    }
    
    // Logout user
    public static function logout() {
        self::destroy();
    }
    
    // Check session timeout (30 menit default)
    public static function checkTimeout($minutes = 30) {
        self::start();
        
        if (!isset($_SESSION['login_time'])) {
            return false;
        }
        
        $timeout = $minutes * 60; // Convert to seconds
        $elapsed = time() - $_SESSION['login_time'];
        
        if ($elapsed > $timeout) {
            self::logout();
            return true; // Session expired
        }
        
        // Update login time untuk extend session
        $_SESSION['login_time'] = time();
        return false; // Session still valid
    }
}
