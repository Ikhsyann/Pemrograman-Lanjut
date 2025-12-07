<?php
/**
 * WEEK 8: DASHBOARD CONTROLLER
 * Handle multi-role dashboard
 */

require_once __DIR__ . '/../app/Session/SessionGuard.php';
require_once __DIR__ . '/../app/Session/SessionManager.php';
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../models/TempatMakan.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Rating.php';
require_once __DIR__ . '/../models/User.php';

class DashboardController {
    
    public function index() {
        // Require authentication
        SessionGuard::requireAuth();
        
        // Get user role
        $role = SessionManager::getRole();
        $user = SessionManager::getUser();
        
        // Get statistics based on role
        $stats = $this->getStatistics($role);
        
        // Load appropriate dashboard based on role
        switch ($role) {
            case 'admin':
                require_once __DIR__ . '/../views/dashboard/admin.php';
                break;
            case 'manager':
                require_once __DIR__ . '/../views/dashboard/manager.php';
                break;
            case 'staff':
                require_once __DIR__ . '/../views/dashboard/staff.php';
                break;
            default:
                SessionManager::flash('error', 'Role tidak valid.');
                header('Location: /week9/praktikum/index.php?page=login');
                exit;
        }
    }
    
    private function getStatistics($role) {
        $tempatMakanModel = new TempatMakan();
        $menuModel = new Menu();
        $ratingModel = new Rating();
        $userModel = new User();
        
        $stats = [
            'total_tempat_makan' => 0,
            'total_menu' => 0,
            'total_rating' => 0,
            'total_users' => 0,
            'avg_rating' => 0,
            'recent_tempat_makan' => [],
            'recent_ratings' => [],
            'users_by_role' => [],
            'tempat_by_lokasi' => []
        ];
        
        try {
            // Statistics available for all roles
            $stats['total_tempat_makan'] = $tempatMakanModel->getTotalTempatMakan();
            $stats['total_menu'] = $menuModel->getTotalMenu();
            $stats['total_rating'] = $ratingModel->getTotalRating();
            $stats['avg_rating'] = $ratingModel->getAverageRating();
            
            // Recent data
            $stats['recent_tempat_makan'] = $tempatMakanModel->getRecentTempatMakan(5);
            $stats['recent_ratings'] = $ratingModel->getRecentRatings(5);
            
            // Admin & Manager only statistics
            if ($role === 'admin' || $role === 'manager') {
                $stats['tempat_by_lokasi'] = $tempatMakanModel->getCountByLokasi();
            }
            
            // Admin only statistics
            if ($role === 'admin') {
                $stats['total_users'] = $userModel->getTotalUsers();
                $stats['users_by_role'] = $userModel->getCountByRole();
                $stats['recent_users'] = $userModel->getRecentUsers(5);
            }
            
        } catch (Exception $e) {
            // Log error or handle gracefully
            $stats['error'] = $e->getMessage();
        }
        
        return $stats;
    }
}
