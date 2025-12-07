<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/TempatMakan.php';

// WEEK 8: Authentication & Authorization
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/Middleware/RoleMiddleware.php';
require_once __DIR__ . '/../app/Session/SessionGuard.php';

class RestoreController extends Controller {
private $tempatMakan;

public function __construct() {
// WEEK 8: Require authentication
$authMiddleware = new AuthMiddleware();
$authMiddleware->handle();

// WEEK 8: Only manager and admin can access restore
RoleMiddleware::requirePermission('restore');

$this->tempatMakan = new TempatMakan();
}

	public function index() {
		// WEEK 7: Auto delete data yang sudah > 30 hari
		$deletedCount = $this->tempatMakan->autoDeleteOld(30);
		
		if ($deletedCount > 0) {
			$this->setFlash('success', "{$deletedCount} data otomatis dihapus permanen (lebih dari 30 hari)");
		}

		// Ambil semua data yang sudah soft delete
		$deletedData = $this->tempatMakan->getDeleted();
		
		// WEEK 9: Get current user
		$currentUser = SessionGuard::user();

		$this->render('restore/index', [
			'data' => $deletedData,
			'user' => $currentUser,
			'flash' => $this->getFlash(),
			'currentController' => 'restore'
		]);
	}

public function restore() {
$id = $_POST['id'] ?? null;
        
if (!$id) {
$this->setFlash('error', 'ID tidak ditemukan!');
$this->redirect('index.php?c=restore&a=index');
return;
}

$result = $this->tempatMakan->restore($id);
        
if ($result) {
$this->setFlash('success', 'Data berhasil dipulihkan!');
} else {
$this->setFlash('error', 'Gagal memulihkan data!');
}
        
$this->redirect('index.php?c=restore&a=index');
}

public function permanentDelete() {
// WEEK 8: Only admin can force delete
RoleMiddleware::requirePermission('force_delete');

$id = $_POST['id'] ?? null;
        
if (!$id) {
$this->setFlash('error', 'ID tidak ditemukan!');
$this->redirect('index.php?c=restore&a=index');
return;
}

// Hard delete - hapus permanen
$result = $this->tempatMakan->hardDelete($id);
        
if ($result) {
$this->setFlash('success', 'Data berhasil dihapus permanen!');
} else {
$this->setFlash('error', 'Gagal menghapus data permanen!');
}
        
$this->redirect('index.php?c=restore&a=index');
}

// === WEEK 7 ENHANCEMENTS - BULK ACTIONS ===

public function bulkRestore() {
$ids = $_POST['ids'] ?? [];

if (empty($ids)) {
$this->setFlash('error', 'Tidak ada data yang dipilih!');
$this->redirect('index.php?c=restore&a=index');
return;
}

		$count = $this->tempatMakan->restoreBulk($ids);
		
		if ($count > 0) {
			$this->setFlash('success', "{$count} data berhasil dipulihkan!");
		} else {
			$this->setFlash('error', 'Gagal memulihkan data!');
		}$this->redirect('index.php?c=restore&a=index');
}

public function bulkDelete() {
// WEEK 8: Only admin can force delete
RoleMiddleware::requirePermission('force_delete');

$ids = $_POST['ids'] ?? [];

if (empty($ids)) {
$this->setFlash('error', 'Tidak ada data yang dipilih!');
$this->redirect('index.php?c=restore&a=index');
return;
}

		$count = $this->tempatMakan->forceDeleteBulk($ids);
		
		if ($count > 0) {
			$this->setFlash('success', "{$count} data berhasil dihapus permanen!");
		} else {
			$this->setFlash('error', 'Gagal menghapus data permanen!');
		}$this->redirect('index.php?c=restore&a=index');
}

// === WEEK 9: APPROVAL SYSTEM ===

public function pendingDeletes() {
// Check authorization - Manager or Admin only
$roleMiddleware = new RoleMiddleware(['manager', 'admin']);
$roleMiddleware->handle();

$pendingData = $this->tempatMakan->getPendingDeletes();

$this->render('restore/pending', [
'data' => $pendingData,
'flash' => $this->getFlash(),
'currentController' => 'restore'
]);
}

public function reviewDelete() {
// Check authorization - Manager or Admin only
$roleMiddleware = new RoleMiddleware(['manager', 'admin']);
$roleMiddleware->handle();

$id = $_POST['id'] ?? null;
$action = $_POST['action'] ?? null;

if (!$id || !$action) {
$this->setFlash('error', 'Data tidak lengkap!');
$this->redirect('index.php?c=restore&a=pendingDeletes');
return;
}

$user = SessionManager::getUser();  // Use SessionManager instead of SessionGuard
$reviewer_id = $user['id_user'] ?? null;

if (!$reviewer_id) {
$this->setFlash('error', 'User tidak terdeteksi! Silakan login ulang.');
$this->redirect('index.php?c=restore&a=pendingDeletes');
return;
}

if ($action === 'approve') {
$result = $this->tempatMakan->updateReviewStatus($id, 'approved', $reviewer_id);

if ($result) {
$this->setFlash('success', 'Penghapusan disetujui! Admin dapat menghapus permanen.');
} else {
$this->setFlash('error', 'Gagal approve penghapusan!');
}

} elseif ($action === 'reject') {
$result = $this->tempatMakan->updateReviewStatus($id, 'rejected', $reviewer_id);

if ($result) {
$this->tempatMakan->restore($id);
$this->setFlash('success', 'Penghapusan ditolak! Data berhasil dipulihkan.');
} else {
$this->setFlash('error', 'Gagal reject penghapusan!');
}
}

$this->redirect('index.php?c=restore&a=pendingDeletes');
}
}
