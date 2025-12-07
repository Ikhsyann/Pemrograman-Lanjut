<?php
/**
 * WEEK 8: USER MODEL
 * Handle authentication, authorization, dan user management
 */

require_once __DIR__ . '/../config/database.php';

class User {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }
    
    /**
     * AUTHENTICATION METHODS
     */
    
    // Find user by username
    public function findByUsername($username) {
        $query = "SELECT * FROM users WHERE username = ? AND is_active = 1 LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Find user by email
    public function findByEmail($email) {
        $query = "SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Find user by ID
    public function findById($id) {
        $query = "SELECT * FROM users WHERE id_user = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Verify login credentials
    public function verifyLogin($username, $password) {
        $user = $this->findByUsername($username);
        
        if (!$user) {
            return false;
        }
        
        // Verify password dengan bcrypt
        if (password_verify($password, $user['password'])) {
            // Update last login
            $this->updateLastLogin($user['id_user']);
            return $user;
        }
        
        return false;
    }
    
    // Update last login timestamp
    public function updateLastLogin($id_user) {
        $query = "UPDATE users SET last_login = NOW() WHERE id_user = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id_user);
        return $stmt->execute();
    }
    
    /**
     * USER CRUD METHODS
     */
    
    // Get all users
    public function getAll() {
        $query = "SELECT id_user, username, nama_lengkap, email, role, 
                  is_active, last_login, created_at 
                  FROM users 
                  ORDER BY created_at DESC";
        $result = $this->conn->query($query);
        
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
    
    // Get users by role
    public function getByRole($role) {
        $query = "SELECT * FROM users WHERE role = ? AND is_active = 1 
                  ORDER BY nama_lengkap ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $role);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    
    // Create new user
    public function create($data) {
        $query = "INSERT INTO users (username, password, nama_lengkap, email, role, avatar) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        $avatar = $data['avatar'] ?? null;
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssssss", 
            $data['username'], 
            $hashedPassword, 
            $data['nama_lengkap'], 
            $data['email'], 
            $data['role'], 
            $avatar
        );
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Update user
    public function update($id, $data) {
        // Check if password is being updated
        if (!empty($data['password'])) {
            $query = "UPDATE users SET 
                      username = ?, 
                      password = ?, 
                      nama_lengkap = ?, 
                      email = ?, 
                      role = ?,
                      avatar = ?
                      WHERE id_user = ?";
            
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
            $avatar = $data['avatar'] ?? null;
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ssssssi", 
                $data['username'],
                $hashedPassword,
                $data['nama_lengkap'],
                $data['email'],
                $data['role'],
                $avatar,
                $id
            );
        } else {
            // Update without changing password
            $query = "UPDATE users SET 
                      username = ?, 
                      nama_lengkap = ?, 
                      email = ?, 
                      role = ?,
                      avatar = ?
                      WHERE id_user = ?";
            
            $avatar = $data['avatar'] ?? null;
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("sssssi", 
                $data['username'],
                $data['nama_lengkap'],
                $data['email'],
                $data['role'],
                $avatar,
                $id
            );
        }
        
        return $stmt->execute();
    }
    
    // Delete user (soft delete - set is_active = 0)
    public function delete($id) {
        $query = "UPDATE users SET is_active = 0 WHERE id_user = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // Activate user
    public function activate($id) {
        $query = "UPDATE users SET is_active = 1 WHERE id_user = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // Hard delete user
    public function forceDelete($id) {
        $query = "DELETE FROM users WHERE id_user = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    /**
     * VALIDATION METHODS
     */
    
    // Check if username already exists
    public function usernameExists($username, $excludeId = null) {
        if ($excludeId) {
            $query = "SELECT COUNT(*) as count FROM users 
                      WHERE username = ? AND id_user != ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("si", $username, $excludeId);
        } else {
            $query = "SELECT COUNT(*) as count FROM users WHERE username = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("s", $username);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }
    
    // Check if email already exists
    public function emailExists($email, $excludeId = null) {
        if ($excludeId) {
            $query = "SELECT COUNT(*) as count FROM users 
                      WHERE email = ? AND id_user != ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("si", $email, $excludeId);
        } else {
            $query = "SELECT COUNT(*) as count FROM users WHERE email = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("s", $email);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }
    
    /**
     * STATISTICS METHODS
     */
    
    // Get total users
    public function getTotalUsers() {
        $query = "SELECT COUNT(*) as total FROM users WHERE is_active = 1";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    
    // Get users count by role
    public function getCountByRole() {
        $query = "SELECT role, COUNT(*) as count 
                  FROM users 
                  WHERE is_active = 1 
                  GROUP BY role";
        $result = $this->conn->query($query);
        
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
    
    // Get recently registered users
    public function getRecentUsers($limit = 5) {
        $query = "SELECT id_user, username, nama_lengkap, role, created_at 
                  FROM users 
                  WHERE is_active = 1 
                  ORDER BY created_at DESC 
                  LIMIT ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
}
