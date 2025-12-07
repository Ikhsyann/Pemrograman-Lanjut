<?php
require_once __DIR__ . '/../config/database.php';

class Lokasi {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    // Get all
    public function getAll() {
        $query = "SELECT * FROM lokasi ORDER BY id ASC";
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
        $stmt = $this->conn->prepare("SELECT * FROM lokasi WHERE id = ?");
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
        $stmt = $this->conn->prepare("INSERT INTO lokasi (nama_kecamatan) VALUES (?)");
        $stmt->bind_param("s", $data['nama_kecamatan']);
        return $stmt->execute();
    }

    // Update
    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE lokasi SET nama_kecamatan = ? WHERE id = ?");
        $stmt->bind_param("si", $data['nama_kecamatan'], $id);
        return $stmt->execute();
    }

    // Delete
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM lokasi WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Validate
    public function validate($data) {
        $errors = [];
        
        if (empty($data['nama_kecamatan'])) {
            $errors['nama_kecamatan'] = 'Nama kecamatan harus diisi!';
        }
        
        return $errors;
    }
}