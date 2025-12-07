<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/TempatMakan.php';
require_once __DIR__ . '/../models/Lokasi.php';
require_once __DIR__ . '/../models/Fasilitas.php';
require_once __DIR__ . '/../app/Validators/Validator.php';
require_once __DIR__ . '/../app/Helpers/Sanitizer.php';
require_once __DIR__ . '/../app/Security/Csrf.php';

// WEEK 8: Authentication & Authorization
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/Middleware/RoleMiddleware.php';
require_once __DIR__ . '/../app/Session/SessionGuard.php';

class TempatMakanController extends Controller {
	private $tempatMakan;
	private $lokasi;
	private $fasilitas;

	public function __construct() {
		// WEEK 8: Require authentication
		$authMiddleware = new AuthMiddleware();
		$authMiddleware->handle();
		
		$this->tempatMakan = new TempatMakan();
		$this->lokasi = new Lokasi();
		$this->fasilitas = new Fasilitas();
	}

	public function index() {
		// WEEK 8: All roles can view
		RoleMiddleware::requirePermission('view');
		$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
		$perPage = 5;

		// Get total count
		$totalRows = $this->tempatMakan->countAll();
		$pagination = $this->paginate($totalRows, $perPage, $page);

		// Get data dengan pagination
		$data = $this->tempatMakan->getAllWithDetailsPaginated($perPage, $pagination['offset']);
		
		$baseUrl = "index.php?c=tempat_makan&a=index";

		$this->render('tempat_makan/index', [
			'data' => $data,
			'pagination' => $pagination,
			'paginationHtml' => $this->renderPagination($pagination, $baseUrl),
			'flash' => $this->getFlash(),
			'currentController' => 'tempat_makan'
		]);
	}

	public function create() {
		// WEEK 8: Only manager and admin can create
		RoleMiddleware::requirePermission('create');
		
		$lokasiList = $this->lokasi->getAll();
		$fasilitasList = $this->fasilitas->getAll();
		
		$this->render('tempat_makan/edit', [
			'lokasiList' => $lokasiList,
			'fasilitasList' => $fasilitasList,
			'data' => null,
			'selectedFasilitas' => [],
			'errors' => $_SESSION['errors'] ?? [],
			'old' => $_SESSION['old'] ?? [],
			'flash' => $this->getFlash(),
			'currentController' => 'tempat_makan'
		]);
		unset($_SESSION['errors'], $_SESSION['old']);
	}

	public function store() {
		// WEEK 8: Only manager and admin can create
		RoleMiddleware::requirePermission('create');
		
		// WEEK 7: CSRF Protection
		if (!Csrf::verifyToken()) {
			Csrf::abort(403, 'CSRF Token Invalid!');
			return;
		}

		// WEEK 7: Sanitize input
		$data = $_POST;
		$data['nama_tempat'] = Sanitizer::name($data['nama_tempat'] ?? '');
		$data['telepon'] = Sanitizer::phone($data['telepon'] ?? '');

		// WEEK 7: Validasi menggunakan Validator class
		$lokasi = new Lokasi();
		$lokasiIds = array_column($lokasi->getAll(), 'id');

		$validator = Validator::make($data);
		$validator->field('nama_tempat', 'Nama Tempat')->required()->minLength(3);
		$validator->field('alamat', 'Alamat')->required();
		$validator->field('id_lokasi', 'Kecamatan')->required()->in($lokasiIds);
		$validator->field('telepon', 'Telepon')
			->required()
			->numeric()
			->phoneBalikpapan()
			->minLength(10)
			->maxLength(15)
			->unique('tempat_makan', 'telepon');
		$validator->field('jam_buka', 'Jam Buka')->required()->timeFormat();
		$validator->field('jam_tutup', 'Jam Tutup')->required()->timeFormat()->afterTime('jam_buka');

		if ($validator->fails()) {
			$_SESSION['errors'] = $validator->getErrors();
			$_SESSION['old'] = $_POST;
			$this->redirect('index.php?c=tempat_makan&a=create');
			return;
		}

		$result = $this->tempatMakan->create($data);
        
		if ($result) {
			// Simpan fasilitas jika ada
			if (isset($_POST['fasilitas']) && is_array($_POST['fasilitas'])) {
				$this->tempatMakan->saveFasilitas($result, $_POST['fasilitas']);
			}
			
			$this->setFlash('success', 'Data tempat makan berhasil ditambahkan!');
		} else {
			$this->setFlash('error', 'Gagal menambahkan data tempat makan!');
		}
        
		$this->redirect('index.php?c=tempat_makan&a=index');
	}

	public function edit() {
		// WEEK 8: Only manager and admin can edit
		RoleMiddleware::requirePermission('edit');
		
		$id = $_GET['id'] ?? null;
        
		if (!$id) {
			$this->setFlash('error', 'ID tidak ditemukan!');
			$this->redirect('index.php?c=tempat_makan&a=index');
			return;
		}

		$data = $this->tempatMakan->find($id);
        
		if (!$data) {
			$this->setFlash('error', 'Data tidak ditemukan!');
			$this->redirect('index.php?c=tempat_makan&a=index');
			return;
		}

		$lokasiList = $this->lokasi->getAll();
		$fasilitasList = $this->fasilitas->getAll();
		$selectedFasilitas = $this->tempatMakan->getFasilitasIds($id);
		
		$this->render('tempat_makan/edit', [
			'lokasiList' => $lokasiList,
			'fasilitasList' => $fasilitasList,
			'data' => $data,
			'selectedFasilitas' => $selectedFasilitas,
			'errors' => $_SESSION['errors'] ?? [],
			'old' => $_SESSION['old'] ?? [],
			'flash' => $this->getFlash(),
			'currentController' => 'tempat_makan'
		]);
		unset($_SESSION['errors'], $_SESSION['old']);
	}

	public function update() {
		// WEEK 8: Only manager and admin can edit
		RoleMiddleware::requirePermission('edit');
		
		$id = $_POST['id'] ?? null;
        
		if (!$id) {
			$this->setFlash('error', 'ID tidak ditemukan!');
			$this->redirect('index.php?c=tempat_makan&a=index');
			return;
		}

		// WEEK 7: CSRF Protection
		if (!Csrf::verifyToken()) {
			Csrf::abort(403, 'CSRF Token Invalid!');
			return;
		}

		// WEEK 7: Sanitize input
		$data = $_POST;
		$data['nama_tempat'] = Sanitizer::name($data['nama_tempat'] ?? '');
		$data['telepon'] = Sanitizer::phone($data['telepon'] ?? '');

		// WEEK 7: Validasi menggunakan Validator class
		$lokasi = new Lokasi();
		$lokasiIds = array_column($lokasi->getAll(), 'id');

		$validator = Validator::make($data);
		$validator->exclude($id); // Exclude current ID untuk unique validation
		$validator->field('nama_tempat', 'Nama Tempat')->required()->minLength(3);
		$validator->field('alamat', 'Alamat')->required();
		$validator->field('id_lokasi', 'Kecamatan')->required()->in($lokasiIds);
		$validator->field('telepon', 'Telepon')
			->required()
			->numeric()
			->phoneBalikpapan()
			->minLength(10)
			->maxLength(15)
			->unique('tempat_makan', 'telepon');
		$validator->field('jam_buka', 'Jam Buka')->required()->timeFormat();
		$validator->field('jam_tutup', 'Jam Tutup')->required()->timeFormat()->afterTime('jam_buka');

		if ($validator->fails()) {
			$_SESSION['errors'] = $validator->getErrors();
			$_SESSION['old'] = $_POST;
			$this->redirect("index.php?c=tempat_makan&a=edit&id=$id");
			return;
		}

		$result = $this->tempatMakan->update($id, $data);
        
		if ($result) {
			// Update fasilitas
			$this->tempatMakan->deleteFasilitas($id);
			if (isset($_POST['fasilitas']) && is_array($_POST['fasilitas'])) {
				$this->tempatMakan->saveFasilitas($id, $_POST['fasilitas']);
			}
			
			$this->setFlash('success', 'Data tempat makan berhasil diupdate!');
		} else {
			$this->setFlash('error', 'Gagal mengupdate data tempat makan!');
		}
        
		$this->redirect('index.php?c=tempat_makan&a=index');
	}

	public function delete() {
		// WEEK 8: Only admin can delete
		RoleMiddleware::requirePermission('delete');
		
		$id = $_POST['id'] ?? null;
		$reason = $_POST['reason'] ?? 'Tidak ada alasan spesifik';
        
		if (!$id) {
			$this->setFlash('error', 'ID tidak ditemukan!');
			$this->redirect('index.php?c=tempat_makan&a=index');
			return;
		}

		// WEEK 9: Track who deleted and why
		$user = SessionManager::getUser();  // Use SessionManager instead of SessionGuard
		$deleted_by = $user['id_user'] ?? null;

		if (!$deleted_by) {
			$this->setFlash('error', 'User tidak terdeteksi! Silakan login ulang.');
			$this->redirect('index.php?c=tempat_makan&a=index');
			return;
		}

		// SOFT DELETE - set deleted_at with tracking
		$result = $this->tempatMakan->softDelete($id, $deleted_by, $reason);
        
		if ($result) {
			$this->setFlash('success', 'Data tempat makan berhasil dihapus (menunggu review Manager)!');
		} else {
			$this->setFlash('error', 'Gagal menghapus data tempat makan!');
		}
        
		$this->redirect('index.php?c=tempat_makan&a=index');
	}
}