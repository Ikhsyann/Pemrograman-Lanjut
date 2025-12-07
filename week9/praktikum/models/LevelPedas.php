<?php
require_once __DIR__ . '/../config/database.php';

class LevelPedas {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    // Get all
    public function getAll() {
        $query = "SELECT * FROM level_pedas ORDER BY id ASC";
        $result = $this->conn->query($query);
        
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    // Find by ID
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM level_pedas WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    // Create
    public function create($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO level_pedas (nama_level, deskripsi) VALUES (?, ?)"
        );
        
        $stmt->bind_param("ss", $data['nama_level'], $data['deskripsi']);
        return $stmt->execute();
    }

    // Update
    public function update($id, $data) {
        $stmt = $this->conn->prepare(
            "UPDATE level_pedas SET nama_level = ?, deskripsi = ? WHERE id = ?"
        );
        
        $stmt->bind_param("ssi", $data['nama_level'], $data['deskripsi'], $id);
        return $stmt->execute();
    }

    // Delete
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM level_pedas WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Validate
    public function validate($data) {
        $errors = [];
        
        if (empty($data['nama_level'])) {
            $errors['nama_level'] = 'Nama level harus diisi!';
        }
        
        return $errors;
    }
}