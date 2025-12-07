<?php
/**
 * WEEK 8: ROLE MIDDLEWARE
 * Check user role and permissions
 */

require_once __DIR__ . '/Middleware.php';
require_once __DIR__ . '/../Session/SessionManager.php';
require_once __DIR__ . '/AuthMiddleware.php';

class RoleMiddleware extends Middleware {
    
    private $allowedRoles;
    
    public function __construct($allowedRoles = []) {
        // Convert string to array
        if (!is_array($allowedRoles)) {
            $allowedRoles = [$allowedRoles];
        }
        $this->allowedRoles = $allowedRoles;
    }
    
    public function handle($request = null) {
        // First, check if authenticated
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();
        
        // Get user role
        $userRole = SessionManager::getRole();
        
        // Check if user role is in allowed roles
        if (!in_array($userRole, $this->allowedRoles)) {
            SessionManager::flash('error', 'Anda tidak memiliki akses ke halaman ini.');
            $this->redirect('/week9/praktikum/index.php?page=dashboard');
        }
        
        return true;
    }
    
    /**
     * STATIC PERMISSION CHECKER METHODS
     */
    
    // Check if user has specific permission
    public static function hasPermission($action) {
        $role = SessionManager::getRole();
        
        // Define permissions for each role
        $permissions = [
            'admin' => [
                'view', 'create', 'edit', 'delete', 
                'manage_users', 'view_reports', 'restore', 
                'force_delete', 'manage_system'
            ],
            'manager' => [
                'view', 'create', 'edit', 'delete',
                'view_reports', 'restore'
            ],
            'staff' => [
                'view', 'delete'  // WEEK 9: Staff hanya view dan delete (pending review)
            ]
        ];
        
        if (!isset($permissions[$role])) {
            return false;
        }
        
        return in_array($action, $permissions[$role]);
    }
    
    // Require specific permission
    public static function requirePermission($action) {
        if (!self::hasPermission($action)) {
            SessionManager::flash('error', 'Anda tidak memiliki izin untuk melakukan aksi ini.');
            header('Location: /week9/praktikum/index.php?page=dashboard');
            exit;
        }
    }
    
    // Check if user is admin
    public static function isAdmin() {
        return SessionManager::getRole() === 'admin';
    }
    
    // Check if user is manager or above
    public static function isManagerOrAbove() {
        $role = SessionManager::getRole();
        return in_array($role, ['admin', 'manager']);
    }
    
    // Check if user is staff
    public static function isStaff() {
        return SessionManager::getRole() === 'staff';
    }
    
    // Get all permissions for current user
    public static function getUserPermissions() {
        $role = SessionManager::getRole();
        
        $permissions = [
            'admin' => [
                'view', 'create', 'edit', 'delete', 
                'manage_users', 'view_reports', 'restore', 
                'force_delete', 'manage_system'
            ],
            'manager' => [
                'view', 'create', 'edit', 'delete',
                'view_reports', 'restore'
            ],
            'staff' => [
                'view', 'delete'  // WEEK 9: Staff hanya view dan delete (pending review)
            ]
        ];
        
        return $permissions[$role] ?? [];
    }
    
    // Can view
    public static function canView() {
        return self::hasPermission('view');
    }
    
    // Can create
    public static function canCreate() {
        return self::hasPermission('create');
    }
    
    // Can edit
    public static function canEdit() {
        return self::hasPermission('edit');
    }
    
    // Can delete
    public static function canDelete() {
        return self::hasPermission('delete');
    }
    
    // Can manage users
    public static function canManageUsers() {
        return self::hasPermission('manage_users');
    }
    
    // Can view reports
    public static function canViewReports() {
        return self::hasPermission('view_reports');
    }
}
