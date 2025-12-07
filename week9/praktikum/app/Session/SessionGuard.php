<?php
/**
 * WEEK 8: SESSION GUARD
 * Protect routes and check authentication
 */

require_once __DIR__ . '/SessionManager.php';

class SessionGuard {
    
    // Require authentication - redirect to login if not authenticated
    public static function requireAuth($redirectUrl = '/week9/praktikum/index.php?page=login') {
        SessionManager::start();
        
        // Check session timeout
        if (SessionManager::checkTimeout(30)) {
            SessionManager::flash('error', 'Session Anda telah habis. Silakan login kembali.');
            self::redirect($redirectUrl);
            exit;
        }
        
        // Check if authenticated
        if (!SessionManager::isAuthenticated()) {
            SessionManager::flash('error', 'Anda harus login terlebih dahulu.');
            self::redirect($redirectUrl);
            exit;
        }
    }
    
    // Get current user data
    public static function user() {
        SessionManager::start();
        return SessionManager::get('user');
    }
    
    // Get current user role
    public static function role() {
        SessionManager::start();
        return SessionManager::getRole();
    }
    
    // Get current user ID
    public static function userId() {
        $user = self::user();
        return $user['id_user'] ?? null;
    }
    
    // Require specific role
    public static function requireRole($allowedRoles, $redirectUrl = '/week9/praktikum/index.php?page=dashboard') {
        self::requireAuth(); // First, must be authenticated
        
        $userRole = SessionManager::getRole();
        
        // Convert string to array if needed
        if (!is_array($allowedRoles)) {
            $allowedRoles = [$allowedRoles];
        }
        
        // Check if user role is in allowed roles
        if (!in_array($userRole, $allowedRoles)) {
            SessionManager::flash('error', 'Anda tidak memiliki akses ke halaman ini.');
            self::redirect($redirectUrl);
            exit;
        }
    }
    
    // Require admin role only
    public static function requireAdmin() {
        self::requireRole('admin');
    }
    
    // Require manager or admin role
    public static function requireManagerOrAbove() {
        self::requireRole(['admin', 'manager']);
    }
    
    // Check if user has permission for specific action
    public static function hasPermission($action) {
        $role = SessionManager::getRole();
        
        $permissions = [
            'admin' => ['view', 'create', 'edit', 'delete', 'manage_users', 'view_reports'],
            'manager' => ['view', 'create', 'edit', 'view_reports'],
            'staff' => ['view']
        ];
        
        return isset($permissions[$role]) && in_array($action, $permissions[$role]);
    }
    
    // Require permission
    public static function requirePermission($action) {
        self::requireAuth();
        
        if (!self::hasPermission($action)) {
            SessionManager::flash('error', 'Anda tidak memiliki izin untuk melakukan aksi ini.');
            self::abort(403);
        }
    }
    
    // Redirect if already authenticated (untuk login page)
    public static function redirectIfAuthenticated($redirectUrl = '/week9/praktikum/index.php?page=dashboard') {
        SessionManager::start();
        
        if (SessionManager::isAuthenticated()) {
            self::redirect($redirectUrl);
            exit;
        }
    }
    
    // Abort with HTTP status code
    public static function abort($code = 403, $message = null) {
        http_response_code($code);
        
        $messages = [
            403 => 'Forbidden - Anda tidak memiliki akses ke halaman ini.',
            404 => 'Not Found - Halaman tidak ditemukan.',
            500 => 'Internal Server Error - Terjadi kesalahan pada server.'
        ];
        
        $displayMessage = $message ?? ($messages[$code] ?? 'Error');
        
        echo "<!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Error {$code}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    background: linear-gradient(135deg, #1e2838 0%, #274059 100%);
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #d4e4f7;
                }
                .error-container {
                    text-align: center;
                    padding: 40px;
                    background: rgba(39, 64, 89, 0.5);
                    border-radius: 15px;
                    border: 2px solid #3a5a7d;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
                    max-width: 600px;
                }
                .error-code {
                    font-size: 120px;
                    font-weight: bold;
                    color: #5580aa;
                    margin-bottom: 20px;
                    text-shadow: 0 0 20px rgba(85, 128, 170, 0.5);
                }
                .error-message {
                    font-size: 24px;
                    margin-bottom: 30px;
                    color: #a8d0ff;
                }
                .back-button {
                    display: inline-block;
                    padding: 12px 30px;
                    background: linear-gradient(135deg, #3a5a7d, #274059);
                    color: #fff;
                    text-decoration: none;
                    border-radius: 8px;
                    transition: all 0.3s;
                    border: 1px solid #5580aa;
                }
                .back-button:hover {
                    background: linear-gradient(135deg, #5580aa, #3a5a7d);
                    box-shadow: 0 5px 15px rgba(85, 128, 170, 0.4);
                    transform: translateY(-2px);
                }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <div class='error-code'>{$code}</div>
                <div class='error-message'>{$displayMessage}</div>
                <a href='/week9/praktikum/index.php' class='back-button'>Kembali ke Dashboard</a>
            </div>
        </body>
        </html>";
        exit;
    }
    
    // Helper redirect method
    private static function redirect($url) {
        header("Location: {$url}");
    }
}
