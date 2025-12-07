<?php
require_once __DIR__ . '/../config/database.php';

class Menu {
	private $db;
	private $conn;

	public function __construct() {
		$this->db = new Database();
		$this->conn = $this->db->getConnection();
	}

	public function getAllWithDetails() {
		$query = "SELECT m.*, tm.nama_tempat, lp.nama_level 
				  FROM menu m 
				  LEFT JOIN tempat_makan tm ON m.id_tempat = tm.id 
				  LEFT JOIN level_pedas lp ON m.id_level_pedas = lp.id 
				  WHERE tm.deleted_at IS NULL
				  ORDER BY m.id DESC";
		$result = $this->conn->query($query);
        
		$data = [];
		if ($result && $result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$data[] = $row;
			}
		}
		return $data;
	}

	// Get all dengan pagination
	public function getAllWithDetailsPaginated($limit = 5, $offset = 0) {
		$query = "SELECT m.*, tm.nama_tempat, lp.nama_level 
				  FROM menu m 
				  LEFT JOIN tempat_makan tm ON m.id_tempat = tm.id 
				  LEFT JOIN level_pedas lp ON m.id_level_pedas = lp.id 
				  WHERE tm.deleted_at IS NULL
				  ORDER BY m.id DESC
				  LIMIT {$limit} OFFSET {$offset}";
		$result = $this->conn->query($query);
        
		$data = [];
		if ($result && $result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$data[] = $row;
			}
		}
		return $data;
	}

	// Count all (untuk pagination)
	public function countAll() {
		$query = "SELECT COUNT(*) as total FROM menu m
				  LEFT JOIN tempat_makan tm ON m.id_tempat = tm.id
				  WHERE tm.deleted_at IS NULL";
		$result = $this->conn->query($query);
		$row = $result->fetch_assoc();
		return (int)$row['total'];
	}

	public function find($id) {
		$stmt = $this->conn->prepare("SELECT * FROM menu WHERE id = ?");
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
			"INSERT INTO menu (id_tempat, nama_menu, harga, id_level_pedas, deskripsi) 
			 VALUES (?, ?, ?, ?, ?)"
		);
        
		$stmt->bind_param(
			"isiis",
			$data['id_tempat'],
			$data['nama_menu'],
			$data['harga'],
			$data['id_level_pedas'],
			$data['deskripsi']
		);
        
		return $stmt->execute();
	}

	// Update
	public function update($id, $data) {
		$stmt = $this->conn->prepare(
			"UPDATE menu 
			 SET id_tempat = ?, nama_menu = ?, harga = ?, id_level_pedas = ?, deskripsi = ? 
			 WHERE id = ?"
		);
        
		$stmt->bind_param(
			"isiisi",
			$data['id_tempat'],
			$data['nama_menu'],
			$data['harga'],
			$data['id_level_pedas'],
			$data['deskripsi'],
			$id
		);
        
		return $stmt->execute();
	}

	public function delete($id) {
		$stmt = $this->conn->prepare("DELETE FROM menu WHERE id = ?");
		$stmt->bind_param("i", $id);
		return $stmt->execute();
	}

	public function validate($data) {
		$errors = [];
        
		if (empty($data['id_tempat'])) {
			$errors['id_tempat'] = 'Tempat makan harus dipilih!';
		}
        
		if (empty($data['nama_menu'])) {
			$errors['nama_menu'] = 'Nama menu harus diisi!';
		}
        
		if (empty($data['harga']) || $data['harga'] <= 0) {
			$errors['harga'] = 'Harga harus diisi dan lebih dari 0!';
		}
        
		if (empty($data['id_level_pedas'])) {
			$errors['id_level_pedas'] = 'Level pedas harus dipilih!';
		}
        
		return $errors;
	}

	// WEEK 8: STATISTICS METHOD FOR DASHBOARD

	/**
	 * Get total count of menu
	 */
	public function getTotalMenu() {
		$query = "SELECT COUNT(*) as total 
				  FROM menu m
				  LEFT JOIN tempat_makan tm ON m.id_tempat = tm.id
				  WHERE tm.deleted_at IS NULL";
		$result = $this->conn->query($query);
		$row = $result->fetch_assoc();
		return $row['total'] ?? 0;
	}
}