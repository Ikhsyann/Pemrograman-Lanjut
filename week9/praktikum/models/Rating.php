<?php
require_once __DIR__ . '/../config/database.php';

class Rating {
	private $db;
	private $conn;

	public function __construct() {
		$this->db = new Database();
		$this->conn = $this->db->getConnection();
	}

	// Get all with details
	public function getAllWithDetails() {
		$query = "SELECT r.*, tm.nama_tempat 
				  FROM rating r 
				  LEFT JOIN tempat_makan tm ON r.id_tempat = tm.id 
				  WHERE tm.deleted_at IS NULL
				  ORDER BY r.id DESC";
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
		$query = "SELECT r.*, tm.nama_tempat 
				  FROM rating r 
				  LEFT JOIN tempat_makan tm ON r.id_tempat = tm.id 
				  WHERE tm.deleted_at IS NULL
				  ORDER BY r.id DESC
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
		$query = "SELECT COUNT(*) as total FROM rating r
				  LEFT JOIN tempat_makan tm ON r.id_tempat = tm.id
				  WHERE tm.deleted_at IS NULL";
		$result = $this->conn->query($query);
		$row = $result->fetch_assoc();
		return (int)$row['total'];
	}

	// Find by ID
	public function find($id) {
		$stmt = $this->conn->prepare("SELECT * FROM rating WHERE id = ?");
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
			"INSERT INTO rating (id_tempat, nama_pemberi, nilai_rating, komentar, tanggal_rating) 
			 VALUES (?, ?, ?, ?, ?)"
		);
        
		$stmt->bind_param(
			"isiss",
			$data['id_tempat'],
			$data['nama_pemberi'],
			$data['nilai_rating'],
			$data['komentar'],
			$data['tanggal_rating']
		);
        
		return $stmt->execute();
	}

	// Update
	public function update($id, $data) {
		$stmt = $this->conn->prepare(
			"UPDATE rating 
			 SET id_tempat = ?, nama_pemberi = ?, nilai_rating = ?, komentar = ?, tanggal_rating = ? 
			 WHERE id = ?"
		);
        
		$stmt->bind_param(
			"isissi",
			$data['id_tempat'],
			$data['nama_pemberi'],
			$data['nilai_rating'],
			$data['komentar'],
			$data['tanggal_rating'],
			$id
		);
        
		return $stmt->execute();
	}

	// Delete
	public function delete($id) {
		$stmt = $this->conn->prepare("DELETE FROM rating WHERE id = ?");
		$stmt->bind_param("i", $id);
		return $stmt->execute();
	}

	// Validate
	public function validate($data) {
		$errors = [];
        
		if (empty($data['id_tempat'])) {
			$errors['id_tempat'] = 'Tempat makan harus dipilih!';
		}

		if (empty($data['nama_pemberi'])) {
			$errors['nama_pemberi'] = 'Nama pemberi rating harus diisi!';
		}

		if (empty($data['nilai_rating']) || $data['nilai_rating'] < 1 || $data['nilai_rating'] > 5) {
			$errors['nilai_rating'] = 'Nilai rating harus antara 1-5!';
		}

		if (empty($data['tanggal_rating'])) {
			$errors['tanggal_rating'] = 'Tanggal rating harus diisi!';
		}

		return $errors;
	}

	// WEEK 8: STATISTICS METHODS FOR DASHBOARD

	/**
	 * Get total count of ratings
	 */
	public function getTotalRating() {
		$query = "SELECT COUNT(*) as total 
				  FROM rating r
				  LEFT JOIN tempat_makan tm ON r.id_tempat = tm.id
				  WHERE tm.deleted_at IS NULL";
		$result = $this->conn->query($query);
		$row = $result->fetch_assoc();
		return $row['total'] ?? 0;
	}

	/**
	 * Get average rating
	 */
	public function getAverageRating() {
		$query = "SELECT AVG(r.nilai_rating) as avg_rating 
				  FROM rating r
				  LEFT JOIN tempat_makan tm ON r.id_tempat = tm.id
				  WHERE tm.deleted_at IS NULL";
		$result = $this->conn->query($query);
		$row = $result->fetch_assoc();
		return $row['avg_rating'] ?? 0;
	}

	/**
	 * Get recent ratings
	 */
	public function getRecentRatings($limit = 5) {
		$query = "SELECT r.*, tm.nama_tempat, r.nama_pemberi as nama_reviewer 
				  FROM rating r 
				  LEFT JOIN tempat_makan tm ON r.id_tempat = tm.id 
				  WHERE tm.deleted_at IS NULL 
				  ORDER BY r.tanggal_rating DESC 
				  LIMIT ?";
		$stmt = $this->conn->prepare($query);
		$stmt->bind_param('i', $limit);
		$stmt->execute();
		$result = $stmt->get_result();
		
		$data = [];
		while ($row = $result->fetch_assoc()) {
			$data[] = $row;
		}
		return $data;
	}
}