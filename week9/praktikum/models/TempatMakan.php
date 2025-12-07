<?php
require_once __DIR__ . '/../config/database.php';

class TempatMakan {
	private $db;
	private $conn;

	public function __construct() {
		$this->db = new Database();
		$this->conn = $this->db->getConnection();
	}

	// Get all tempat makan (tidak termasuk yang soft delete)
	public function getAll() {
		$query = "SELECT * FROM tempat_makan WHERE deleted_at IS NULL ORDER BY id DESC";
		$result = $this->conn->query($query);
        
		$data = [];
		if ($result && $result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$data[] = $row;
			}
		}
		return $data;
	}

	// Get all with details + search + sort + lokasi filter + pagination
	public function getAllWithDetails($search = '', $sort_by = 'nama_tempat', $sort_order = 'ASC', $lokasi_filter = '', $limit = 5, $offset = 0) {
		$query = "SELECT tm.*, l.nama_kecamatan 
				  FROM tempat_makan tm 
				  LEFT JOIN lokasi l ON tm.id_lokasi = l.id 
				  WHERE tm.deleted_at IS NULL";
		
		// Add search condition
		if ($search) {
			$search = $this->conn->real_escape_string($search);
			$query .= " AND (tm.nama_tempat LIKE '%{$search}%' 
						OR tm.alamat LIKE '%{$search}%' 
						OR tm.telepon LIKE '%{$search}%')";
		}

		// Add lokasi filter
		if ($lokasi_filter) {
			$lokasi_filter = (int)$lokasi_filter;
			$query .= " AND tm.id_lokasi = {$lokasi_filter}";
		}

		// Add sorting
		$allowedSorts = ['nama_tempat', 'nama_kecamatan', 'telepon'];
		if (in_array($sort_by, $allowedSorts)) {
			if ($sort_by == 'nama_kecamatan') {
				$query .= " ORDER BY l.nama_kecamatan {$sort_order}";
			} else {
				$query .= " ORDER BY tm.{$sort_by} {$sort_order}";
			}
		}

		// Add pagination
		$query .= " LIMIT {$limit} OFFSET {$offset}";
		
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
	public function countAll($search = '', $lokasi_filter = '') {
		$query = "SELECT COUNT(*) as total FROM tempat_makan WHERE deleted_at IS NULL";
		
		if ($search) {
			$search = $this->conn->real_escape_string($search);
			$query .= " AND (nama_tempat LIKE '%{$search}%' 
						OR alamat LIKE '%{$search}%' 
						OR telepon LIKE '%{$search}%')";
		}

		if ($lokasi_filter) {
			$lokasi_filter = (int)$lokasi_filter;
			$query .= " AND id_lokasi = {$lokasi_filter}";
		}

		$result = $this->conn->query($query);
		$row = $result->fetch_assoc();
		return (int)$row['total'];
	}

	// Get all dengan pagination untuk halaman tempat_makan
	public function getAllWithDetailsPaginated($limit = 5, $offset = 0) {
		$query = "SELECT tm.*, l.nama_kecamatan 
				  FROM tempat_makan tm 
				  LEFT JOIN lokasi l ON tm.id_lokasi = l.id 
				  WHERE tm.deleted_at IS NULL
				  ORDER BY tm.id DESC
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

	// Find by ID
	public function find($id) {
		$stmt = $this->conn->prepare("SELECT * FROM tempat_makan WHERE id = ? AND deleted_at IS NULL");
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
			"INSERT INTO tempat_makan (nama_tempat, alamat, id_lokasi, telepon, jam_buka, jam_tutup) 
			 VALUES (?, ?, ?, ?, ?, ?)"
		);
        
		$stmt->bind_param(
			"ssisss",
			$data['nama_tempat'],
			$data['alamat'],
			$data['id_lokasi'],
			$data['telepon'],
			$data['jam_buka'],
			$data['jam_tutup']
		);
        
		if ($stmt->execute()) {
			return $this->conn->insert_id;
		}
		return false;
	}

	// Update
	public function update($id, $data) {
		$stmt = $this->conn->prepare(
			"UPDATE tempat_makan 
			 SET nama_tempat = ?, alamat = ?, id_lokasi = ?, telepon = ?, jam_buka = ?, jam_tutup = ? 
			 WHERE id = ?"
		);
        
		$stmt->bind_param(
			"ssisssi",
			$data['nama_tempat'],
			$data['alamat'],
			$data['id_lokasi'],
			$data['telepon'],
			$data['jam_buka'],
			$data['jam_tutup'],
			$id
		);
        
		return $stmt->execute();
	}

	// Soft Delete with tracking
	public function softDelete($id, $deleted_by = null, $delete_reason = null) {
		$stmt = $this->conn->prepare(
			"UPDATE tempat_makan 
			 SET deleted_at = NOW(), 
			     deleted_by = ?, 
			     delete_reason = ?,
			     review_status = 'pending'
			 WHERE id = ?"
		);
		$stmt->bind_param("isi", $deleted_by, $delete_reason, $id);
		return $stmt->execute();
	}

	// Hard Delete (permanent)
	public function hardDelete($id) {
		$stmt = $this->conn->prepare("DELETE FROM tempat_makan WHERE id = ?");
		$stmt->bind_param("i", $id);
		return $stmt->execute();
	}

	// Get deleted data (soft deleted)
	public function getDeleted() {
		$query = "SELECT tm.*, l.nama_kecamatan,
				  u1.username as deleted_by_username,
				  u2.username as reviewed_by_username
				  FROM tempat_makan tm 
				  LEFT JOIN lokasi l ON tm.id_lokasi = l.id 
				  LEFT JOIN users u1 ON tm.deleted_by = u1.id_user
				  LEFT JOIN users u2 ON tm.reviewed_by = u2.id_user
				  WHERE tm.deleted_at IS NOT NULL 
				  ORDER BY tm.deleted_at DESC";
		$result = $this->conn->query($query);
        
		$data = [];
		if ($result && $result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$data[] = $row;
			}
		}
		return $data;
	}

	// Restore (undo soft delete)
	public function restore($id) {
		$stmt = $this->conn->prepare("UPDATE tempat_makan SET deleted_at = NULL WHERE id = ?");
		$stmt->bind_param("i", $id);
		return $stmt->execute();
	}

	// Validate dengan validasi advanced
	public function validate($data, $id = null) {
		$errors = [];
        
		// Validasi nama_tempat
		if (empty($data['nama_tempat'])) {
			$errors['nama_tempat'] = 'Nama tempat harus diisi!';
		} elseif (strlen($data['nama_tempat']) < 3) {
			$errors['nama_tempat'] = 'Nama tempat minimal 3 karakter!';
		}
        
		// Validasi alamat
		if (empty($data['alamat'])) {
			$errors['alamat'] = 'Alamat harus diisi!';
		}
        
		// Validasi lokasi
		if (empty($data['id_lokasi'])) {
			$errors['id_lokasi'] = 'Lokasi harus dipilih!';
		}
        
		// Validasi telepon - HARUS ANGKA dan KODE UNIK (0542 untuk Balikpapan)
		if (empty($data['telepon'])) {
			$errors['telepon'] = 'Telepon harus diisi!';
		} elseif (!preg_match('/^[0-9]+$/', $data['telepon'])) {
			$errors['telepon'] = 'Telepon harus berisi angka saja!';
		} elseif (!preg_match('/^0542/', $data['telepon'])) {
			$errors['telepon'] = 'Telepon harus dimulai dengan kode area Balikpapan (0542)!';
		} elseif (strlen($data['telepon']) < 10 || strlen($data['telepon']) > 15) {
			$errors['telepon'] = 'Telepon harus antara 10-15 digit!';
		} else {
			// Cek unique telepon
			$checkQuery = "SELECT id FROM tempat_makan WHERE telepon = ? AND deleted_at IS NULL";
			if ($id) {
				$checkQuery .= " AND id != ?";
				$stmt = $this->conn->prepare($checkQuery);
				$stmt->bind_param("si", $data['telepon'], $id);
			} else {
				$stmt = $this->conn->prepare($checkQuery);
				$stmt->bind_param("s", $data['telepon']);
			}
			$stmt->execute();
			$result = $stmt->get_result();
			if ($result->num_rows > 0) {
				$errors['telepon'] = 'Nomor telepon sudah digunakan!';
			}
		}
        
		// Validasi jam_buka - format TIME
		if (empty($data['jam_buka'])) {
			$errors['jam_buka'] = 'Jam buka harus diisi!';
		} elseif (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $data['jam_buka'])) {
			$errors['jam_buka'] = 'Format jam buka tidak valid! (contoh: 09:00 atau 09:00:00)';
		}

		// Validasi jam_tutup - format TIME
		if (empty($data['jam_tutup'])) {
			$errors['jam_tutup'] = 'Jam tutup harus diisi!';
		} elseif (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $data['jam_tutup'])) {
			$errors['jam_tutup'] = 'Format jam tutup tidak valid! (contoh: 21:00 atau 21:00:00)';
		}

		// Validasi jam tutup harus lebih besar dari jam buka
		if (empty($errors['jam_buka']) && empty($errors['jam_tutup'])) {
			if (strtotime($data['jam_tutup']) <= strtotime($data['jam_buka'])) {
				$errors['jam_tutup'] = 'Jam tutup harus lebih besar dari jam buka!';
			}
		}
        
		return $errors;
	}

	// === FASILITAS FUNCTIONS ===
	
	// Get fasilitas IDs untuk tempat makan tertentu
	public function getFasilitasIds($id_tempat) {
		$query = "SELECT id_fasilitas FROM tempat_makan_fasilitas WHERE id_tempat = ?";
		$stmt = $this->conn->prepare($query);
		$stmt->bind_param("i", $id_tempat);
		$stmt->execute();
		$result = $stmt->get_result();
		
		$ids = [];
		while ($row = $result->fetch_assoc()) {
			$ids[] = $row['id_fasilitas'];
		}
		return $ids;
	}

	// Get fasilitas lengkap untuk tempat makan tertentu
	public function getFasilitas($id_tempat) {
		$query = "SELECT f.* FROM fasilitas f
				  INNER JOIN tempat_makan_fasilitas tmf ON f.id = tmf.id_fasilitas
				  WHERE tmf.id_tempat = ?
				  ORDER BY f.nama_fasilitas";
		$stmt = $this->conn->prepare($query);
		$stmt->bind_param("i", $id_tempat);
		$stmt->execute();
		$result = $stmt->get_result();
		
		$data = [];
		while ($row = $result->fetch_assoc()) {
			$data[] = $row;
		}
		return $data;
	}

	// Save multiple fasilitas
	public function saveFasilitas($id_tempat, $fasilitas_ids) {
		foreach ($fasilitas_ids as $id_fasilitas) {
			$this->addFasilitas($id_tempat, $id_fasilitas);
		}
	}

	// Add single fasilitas
	public function addFasilitas($id_tempat, $id_fasilitas) {
		$stmt = $this->conn->prepare(
			"INSERT IGNORE INTO tempat_makan_fasilitas (id_tempat, id_fasilitas) VALUES (?, ?)"
		);
		$stmt->bind_param("ii", $id_tempat, $id_fasilitas);
		return $stmt->execute();
	}

	// Remove fasilitas
	public function removeFasilitas($id_tempat, $id_fasilitas) {
		$stmt = $this->conn->prepare(
			"DELETE FROM tempat_makan_fasilitas WHERE id_tempat = ? AND id_fasilitas = ?"
		);
		$stmt->bind_param("ii", $id_tempat, $id_fasilitas);
		return $stmt->execute();
	}

	// Delete all fasilitas for tempat makan
	public function deleteFasilitas($id_tempat) {
		$stmt = $this->conn->prepare("DELETE FROM tempat_makan_fasilitas WHERE id_tempat = ?");
		$stmt->bind_param("i", $id_tempat);
		return $stmt->execute();
	}

	// === WEEK 7 ENHANCEMENTS ===

	/**
	 * AUTO DELETE OLD (30 HARI)
	 * Data yang sudah lebih dari 30 hari di soft delete akan otomatis terhapus permanen
	 * 
	 * @param int $days Jumlah hari (default 30)
	 * @return int Jumlah data yang dihapus
	 */
	public function autoDeleteOld($days = 30) {
		$query = "DELETE FROM tempat_makan 
				  WHERE deleted_at IS NOT NULL 
				  AND deleted_at < DATE_SUB(NOW(), INTERVAL ? DAY)";
		
		$stmt = $this->conn->prepare($query);
		$stmt->bind_param("i", $days);
		$stmt->execute();
		
		return $stmt->affected_rows;
	}

	/**
	 * BULK RESTORE
	 * Restore/pulihkan beberapa data sekaligus
	 * 
	 * @param array $ids Array ID yang akan di-restore
	 * @return int Jumlah data yang di-restore
	 */
	public function restoreBulk($ids) {
		if (empty($ids) || !is_array($ids)) {
			return 0;
		}

		// Sanitize IDs
		$ids = array_map('intval', $ids);
		$placeholders = implode(',', array_fill(0, count($ids), '?'));

		$query = "UPDATE tempat_makan SET deleted_at = NULL WHERE id IN ({$placeholders})";
		$stmt = $this->conn->prepare($query);

		// Bind params dinamis
		$types = str_repeat('i', count($ids));
		$stmt->bind_param($types, ...$ids);
		
			$stmt->execute();
		return $stmt->affected_rows;
	}

	// === WEEK 9: APPROVAL SYSTEM ===

	/**
	 * Get pending deletes (untuk Manager review)
	 * Data yang sudah di-soft delete tapi belum di-review
	 */
	public function getPendingDeletes() {
		$query = "SELECT tm.*, l.nama_kecamatan,
				  u1.username as deleted_by_username,
				  u1.role as deleted_by_role
				  FROM tempat_makan tm 
				  LEFT JOIN lokasi l ON tm.id_lokasi = l.id 
				  LEFT JOIN users u1 ON tm.deleted_by = u1.id_user
				  WHERE tm.deleted_at IS NOT NULL 
				  AND tm.review_status = 'pending'
				  ORDER BY tm.deleted_at DESC";
		
		$result = $this->conn->query($query);
		$data = [];
		while ($row = $result->fetch_assoc()) {
			$data[] = $row;
		}
		return $data;
	}

	/**
	 * Update review status (Manager approve/reject)
	 */
	public function updateReviewStatus($id, $status, $reviewer_id) {
		$stmt = $this->conn->prepare(
			"UPDATE tempat_makan 
			 SET review_status = ?, 
			     reviewed_by = ?,
			     reviewed_at = NOW()
			 WHERE id = ?"
		);
		$stmt->bind_param("sii", $status, $reviewer_id, $id);
		return $stmt->execute();
	}

	/**
	 * Get approved deletes (untuk Admin final delete)
	 * Hanya data yang sudah approved Manager yang bisa di-force delete
	 */
	public function getApprovedDeletes() {
		$query = "SELECT tm.*, l.nama_kecamatan,
				  u1.username as deleted_by_username,
				  u2.username as reviewed_by_username
				  FROM tempat_makan tm 
				  LEFT JOIN lokasi l ON tm.id_lokasi = l.id 
				  LEFT JOIN users u1 ON tm.deleted_by = u1.id_user
				  LEFT JOIN users u2 ON tm.reviewed_by = u2.id_user
				  WHERE tm.deleted_at IS NOT NULL 
				  AND tm.review_status = 'approved'
				  ORDER BY tm.deleted_at DESC";
		
		$result = $this->conn->query($query);
		$data = [];
		while ($row = $result->fetch_assoc()) {
			$data[] = $row;
		}
		return $data;
	}

	/**
	 * Count pending reviews (untuk badge notification)
	 */
	public function countPendingReviews() {
		$query = "SELECT COUNT(*) as total 
				  FROM tempat_makan 
				  WHERE deleted_at IS NOT NULL 
				  AND review_status = 'pending'";
		
		$result = $this->conn->query($query);
		$row = $result->fetch_assoc();
		return $row['total'] ?? 0;
	}

	// WEEK 8: STATISTICS METHODS FOR DASHBOARD

	/**
	 * Get total count of active tempat makan
	 */
	public function getTotalTempatMakan() {
		$query = "SELECT COUNT(*) as total FROM tempat_makan WHERE deleted_at IS NULL";
		$result = $this->conn->query($query);
		$row = $result->fetch_assoc();
		return $row['total'] ?? 0;
	}

	/**
	 * Get recent tempat makan
	 */
	public function getRecentTempatMakan($limit = 5) {
		$query = "SELECT tm.*, l.nama_kecamatan as nama_lokasi 
				  FROM tempat_makan tm 
				  LEFT JOIN lokasi l ON tm.id_lokasi = l.id 
				  WHERE tm.deleted_at IS NULL 
				  ORDER BY tm.created_at DESC 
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

	/**
	 * Get count by lokasi
	 */
	public function getCountByLokasi() {
		$query = "SELECT l.nama_kecamatan as nama_lokasi, COUNT(tm.id) as count 
				  FROM tempat_makan tm 
				  LEFT JOIN lokasi l ON tm.id_lokasi = l.id 
				  WHERE tm.deleted_at IS NULL 
				  GROUP BY tm.id_lokasi 
				  ORDER BY count DESC";
		$result = $this->conn->query($query);
		
		$data = [];
		while ($row = $result->fetch_assoc()) {
			$data[] = $row;
		}
		return $data;
	}	/**
	 * BULK DELETE (PERMANENT)
	 * Hapus permanen beberapa data sekaligus
	 * 
	 * @param array $ids Array ID yang akan dihapus permanen
	 * @return int Jumlah data yang dihapus
	 */
	public function forceDeleteBulk($ids) {
		if (empty($ids) || !is_array($ids)) {
			return 0;
		}

		// Sanitize IDs
		$ids = array_map('intval', $ids);
		$placeholders = implode(',', array_fill(0, count($ids), '?'));

		$query = "DELETE FROM tempat_makan WHERE id IN ({$placeholders})";
		$stmt = $this->conn->prepare($query);

		// Bind params dinamis
		$types = str_repeat('i', count($ids));
		$stmt->bind_param($types, ...$ids);
		
		$stmt->execute();
		return $stmt->affected_rows;
	}
}