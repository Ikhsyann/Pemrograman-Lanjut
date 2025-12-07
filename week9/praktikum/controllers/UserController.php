<?php
/**
 * WEEK 8: USER CONTROLLER
 * Handle user management (Admin only)
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../app/Session/SessionGuard.php';
require_once __DIR__ . '/../app/Session/SessionManager.php';
require_once __DIR__ . '/../app/Middleware/RoleMiddleware.php';
require_once __DIR__ . '/../app/Validators/Validator.php';
require_once __DIR__ . '/../app/Helpers/Sanitizer.php';

class UserController {
    
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
        
        // Only admin can access user management
        SessionGuard::requireAdmin();
    }
    
    /**
     * Display list of users
     */
    public function index() {
        $users = $this->userModel->getAll();
        require_once __DIR__ . '/../views/users/index.php';
    }
    
    /**
     * Show create user form
     */
    public function create() {
        require_once __DIR__ . '/../views/users/create.php';
    }
    
    /**
     * Store new user
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /week9/praktikum/index.php?page=users');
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
            header('Location: /week9/praktikum/index.php?page=users&a=create');
            exit;
        }
        
        // Check if username already exists
        if ($this->userModel->usernameExists($data['username'])) {
            SessionManager::flash('error', 'Username sudah digunakan.');
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=users&a=create');
            exit;
        }
        
        // Check if email already exists
        if ($this->userModel->emailExists($data['email'])) {
            SessionManager::flash('error', 'Email sudah digunakan.');
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=users&a=create');
            exit;
        }
        
        // Create user
        $userId = $this->userModel->create($data);
        
        if ($userId) {
            SessionManager::flash('success', 'User berhasil ditambahkan.');
            header('Location: /week9/praktikum/index.php?page=users');
            exit;
        } else {
            SessionManager::flash('error', 'Gagal menambahkan user.');
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=users&a=create');
            exit;
        }
    }
    
    /**
     * Show edit user form
     */
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $user = $this->userModel->findById($id);
        
        if (!$user) {
            SessionManager::flash('error', 'User tidak ditemukan.');
            header('Location: /week9/praktikum/index.php?page=users');
            exit;
        }
        
        require_once __DIR__ . '/../views/users/edit.php';
    }
    
    /**
     * Update user
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /week9/praktikum/index.php?page=users');
            exit;
        }
        
        $id = $_POST['id'] ?? 0;
        
        // Get and sanitize input
        $data = [
            'username' => Sanitizer::alphanumeric($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '', // Optional on update
            'password_confirm' => $_POST['password_confirm'] ?? '',
            'nama_lengkap' => Sanitizer::name($_POST['nama_lengkap'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'role' => $_POST['role'] ?? 'staff'
        ];
        
        // Validation
        $validator = Validator::make($data);
        $validator->field('username', 'Username')->required()->minLength(4);
        $validator->field('nama_lengkap', 'Nama Lengkap')->required()->minLength(3);
        $validator->field('email', 'Email')->required()->email();
        $validator->field('role', 'Role')->required()->in(['admin', 'manager', 'staff']);
        
        // Validate password only if provided
        if (!empty($data['password'])) {
            $validator->field('password', 'Password')->minLength(6);
            $validator->field('password_confirm', 'Konfirmasi Password')->confirmed('password');
        }
        
        if (!$validator->passes()) {
            SessionManager::flash('errors', $validator->errors());
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=users&a=edit&id=' . $id);
            exit;
        }
        
        // Check if username already exists (exclude current user)
        if ($this->userModel->usernameExists($data['username'], $id)) {
            SessionManager::flash('error', 'Username sudah digunakan.');
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=users&a=edit&id=' . $id);
            exit;
        }
        
        // Check if email already exists (exclude current user)
        if ($this->userModel->emailExists($data['email'], $id)) {
            SessionManager::flash('error', 'Email sudah digunakan.');
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=users&a=edit&id=' . $id);
            exit;
        }
        
        // Update user
        if ($this->userModel->update($id, $data)) {
            SessionManager::flash('success', 'User berhasil diupdate.');
            header('Location: /week9/praktikum/index.php?page=users');
            exit;
        } else {
            SessionManager::flash('error', 'Gagal mengupdate user.');
            SessionManager::flash('old', $data);
            header('Location: /week9/praktikum/index.php?page=users&a=edit&id=' . $id);
            exit;
        }
    }
    
    /**
     * Delete user (soft delete)
     */
    public function delete() {
        $id = $_POST['id'] ?? $_GET['id'] ?? 0;
        
        // Prevent deleting own account
        if ($id == SessionManager::getUserId()) {
            SessionManager::flash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
            header('Location: /week9/praktikum/index.php?page=users');
            exit;
        }
        
        if ($this->userModel->delete($id)) {
            SessionManager::flash('success', 'User berhasil dinonaktifkan.');
        } else {
            SessionManager::flash('error', 'Gagal menonaktifkan user.');
        }
        
        header('Location: /week9/praktikum/index.php?page=users');
        exit;
    }
    
    /**
     * Activate user
     */
    public function activate() {
        $id = $_POST['id'] ?? $_GET['id'] ?? 0;
        
        if ($this->userModel->activate($id)) {
            SessionManager::flash('success', 'User berhasil diaktifkan.');
        } else {
            SessionManager::flash('error', 'Gagal mengaktifkan user.');
        }
        
        header('Location: /week9/praktikum/index.php?page=users');
        exit;
    }
}
