<?php
require_once __DIR__ . '/../config/database.php';

class Fasilitas {
	private $db;
	private $conn;

	public function __construct() {
		$this->db = new Database();
		$this->conn = $this->db->getConnection();
	}

	// Get all fasilitas
	public function getAll() {
		$query = "SELECT * FROM fasilitas ORDER BY nama_fasilitas ASC";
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
		$stmt = $this->conn->prepare("SELECT * FROM fasilitas WHERE id = ?");
		$stmt->bind_param("i", $id);
		$stmt->execute();
		$result = $stmt->get_result();
        
		if ($result && $result->num_rows > 0) {
			return $result->fetch_assoc();
		}
		return null;
	}
}