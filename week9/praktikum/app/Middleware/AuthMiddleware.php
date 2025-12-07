<?php
/**
 * WEEK 8: AUTH MIDDLEWARE
 * Check if user is authenticated
 */

require_once __DIR__ . '/Middleware.php';
require_once __DIR__ . '/../Session/SessionManager.php';
require_once __DIR__ . '/../Session/SessionGuard.php';

class AuthMiddleware extends Middleware {
    
    public function handle($request = null) {
        SessionManager::start();
        
        // Check session timeout
        if (SessionManager::checkTimeout(30)) {
            SessionManager::flash('error', 'Session Anda telah habis. Silakan login kembali.');
            $this->redirect('/week9/praktikum/index.php?page=login');
        }
        
        // Check if authenticated
        if (!SessionManager::isAuthenticated()) {
            SessionManager::flash('error', 'Anda harus login terlebih dahulu.');
            $this->redirect('/week9/praktikum/index.php?page=login');
        }
        
        return true;
    }
    
    // Check if current user is authenticated
    public static function check() {
        SessionManager::start();
        return SessionManager::isAuthenticated();
    }
    
    // Get current authenticated user
    public static function user() {
        return SessionManager::getUser();
    }
    
    // Get current user role
    public static function role() {
        return SessionManager::getRole();
    }
    
    // Get current user ID
    public static function userId() {
        return SessionManager::getUserId();
    }
}
