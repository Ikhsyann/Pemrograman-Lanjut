<?php
/**
 * WEEK 8: AUTH CONTROLLER
 * Handle authentication: login, logout, register
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../app/Session/SessionManager.php';
require_once __DIR__ . '/../app/Session/SessionGuard.php';
require_once __DIR__ . '/../app/Validators/Validator.php';
require_once __DIR__ . '/../app/Helpers/Sanitizer.php';

class AuthController {
    
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    /**
     * Show login page
     */
    public function showLoginForm() {
        // Redirect if already authenticated
        SessionGuard::redirectIfAuthenticated();
        
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    /**
     * Handle login request
     */
    public function login() {
        // Redirect if already authenticated
        SessionGuard::redirectIfAuthenticated();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /week9/praktikum/index.php?page=login');
            exit;
        }
        
        // Get and sanitize input
        $username = Sanitizer::alphanumeric($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validation
        $validator = Validator::make(['username' => $username, 'password' => $password]);
        $validator->field('username', 'Username')->required();
        $validator->field('password', 'Password')->required();
        
        if (!$validator->passes()) {
            SessionManager::flash('error', 'Username dan password harus diisi.');
            SessionManager::flash('old_username', $username);
            header('Location: /week9/praktikum/index.php?page=login');
            exit;
        }
        
        // Verify credentials
        $user = $this->userModel->verifyLogin($username, $password);
        
        if (!$user) {
            SessionManager::flash('error', 'Username atau password salah.');
            SessionManager::flash('old_username', $username);
            header('Location: /week9/praktikum/index.php?page=login');
            exit;
        }
        
        // Set session
        SessionManager::setUser($user);
        SessionManager::flash('success', 'Login berhasil! Selamat datang, ' . $user['nama_lengkap']);
        
        // Redirect to dashboard based on role
        header('Location: /week9/praktikum/index.php?page=dashboard');
        exit;
    }
    
    /**
     * Handle logout request
     */
    public function logout() {
        SessionManager::logout();
        SessionManager::flash('success', 'Anda telah berhasil logout.');
        header('Location: /week9/praktikum/index.php?page=login');
        exit;
    }
    
    /**
     * Show register page (optional - for admin to add users)
     */
    public function showRegisterForm() {
        // Only admin can access register page
        SessionGuard::requireAdmin();
        
        require_once __DIR__ . '/../views/auth/register.php';
    }
    
    /**
     * Handle register request
     */
    public function register() {
        // Only admin can register new users
        SessionGuard::requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /week9/praktikum/index.php?page=register');
            exit;
        }
        
        // Get and sanitize input
        $data = [
            'username' => Sanitizer::alphanumeric($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'password_confirm' => $_POST['password_confirm'] ?? '',
            'nama_lengkap' => Sanitizer::name($_POST['nama_lengkap'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'role' => $_POST['role'] ?? 'staff'
        ];
        
        // Validation
        $validator = Validator::make($data);
        $validator->field('username', 'Username')->required()->minLength(4);
        $validator->field('password', 'Password')->required()->minLength(6);
        $validator->field('password_confirm', 'Konfirmasi Password')->required()->confirmed('password');
        $validator->field('nama_lengkap', 'Nama Lengkap')->required()->minLength(3);
        $validator->field('email', 'Email')->required()->email();
        $validator->field('role', 'Role')->required()->in(['admin', 'manager', 'staff']);
        
        if (!$validator->passes()) {
            SessionManager::flash('errors', $validator->errors());
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=register');
            exit;
        }
        
        // Check if username already exists
        if ($this->userModel->usernameExists($data['username'])) {
            SessionManager::flash('error', 'Username sudah digunakan.');
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=register');
            exit;
        }
        
        // Check if email already exists
        if ($this->userModel->emailExists($data['email'])) {
            SessionManager::flash('error', 'Email sudah digunakan.');
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=register');
            exit;
        }
        
        // Create user
        $userId = $this->userModel->create($data);
        
        if ($userId) {
            SessionManager::flash('success', 'User berhasil didaftarkan.');
            header('Location: /week9/praktikum/index.php?page=users');
            exit;
        } else {
            SessionManager::flash('error', 'Gagal mendaftarkan user.');
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=register');
            exit;
        }
    }
}
