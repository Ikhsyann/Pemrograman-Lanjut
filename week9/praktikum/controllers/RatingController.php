<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Rating.php';
require_once __DIR__ . '/../models/TempatMakan.php';
require_once __DIR__ . '/../app/Validators/Validator.php';
require_once __DIR__ . '/../app/Helpers/Sanitizer.php';
require_once __DIR__ . '/../app/Helpers/DateHelper.php';
require_once __DIR__ . '/../app/Security/Csrf.php';

// WEEK 8: Authentication & Authorization
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/Middleware/RoleMiddleware.php';

class RatingController extends Controller {
	private $rating;
	private $tempatMakan;

	public function __construct() {
		// WEEK 8: Require authentication
		$authMiddleware = new AuthMiddleware();
		$authMiddleware->handle();
		
		$this->rating = new Rating();
		$this->tempatMakan = new TempatMakan();
	}

	public function index() {
		// WEEK 8: All roles can view
		RoleMiddleware::requirePermission('view');
		$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
		$perPage = 5;

		// Get total count
		$totalRows = $this->rating->countAll();
		$pagination = $this->paginate($totalRows, $perPage, $page);

		// Get data dengan pagination
		$data = $this->rating->getAllWithDetailsPaginated($perPage, $pagination['offset']);
		
		$baseUrl = "index.php?c=rating&a=index";

		$this->render('rating/index', [
			'data' => $data,
			'pagination' => $pagination,
			'paginationHtml' => $this->renderPagination($pagination, $baseUrl),
			'flash' => $this->getFlash(),
			'currentController' => 'rating'
		]);
	}

	public function create() {
		// WEEK 8: Only manager and admin can create
		RoleMiddleware::requirePermission('create');
		
		$tempatList = $this->tempatMakan->getAll();
        
		$this->render('rating/edit', [
			'tempatList' => $tempatList,
			'data' => null,
			'errors' => $_SESSION['errors'] ?? [],
			'old' => $_SESSION['old'] ?? [],
			'flash' => $this->getFlash(),
			'currentController' => 'rating'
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
		$data['nama_pemberi'] = Sanitizer::name($data['nama_pemberi'] ?? '');

		// WEEK 7: Validasi menggunakan Validator class
		$validator = Validator::make($data);
		$validator->field('id_tempat', 'Tempat Makan')->required();
		$validator->field('nama_pemberi', 'Nama Pemberi')->required();
		$validator->field('nilai_rating', 'Nilai Rating')
			->required()
			->numeric()
			->between(1, 5);
		$validator->field('tanggal_rating', 'Tanggal Rating')
			->required()
			->dateFormat('Y-m-d');

		if ($validator->fails()) {
			$_SESSION['errors'] = $validator->getErrors();
			$_SESSION['old'] = $_POST;
			$this->redirect('index.php?c=rating&a=create');
			return;
		}

		$result = $this->rating->create($data);
        
		if ($result) {
			$this->setFlash('success', 'Rating berhasil ditambahkan!');
		} else {
			$this->setFlash('error', 'Gagal menambahkan rating!');
		}
        
		$this->redirect('index.php?c=rating&a=index');
	}

	public function edit() {
		// WEEK 8: Only manager and admin can edit
		RoleMiddleware::requirePermission('edit');
		
		$id = $_GET['id'] ?? null;
        
		if (!$id) {
			$this->setFlash('error', 'ID tidak ditemukan!');
			$this->redirect('index.php?c=rating&a=index');
			return;
		}

		$data = $this->rating->find($id);
        
		if (!$data) {
			$this->setFlash('error', 'Data tidak ditemukan!');
			$this->redirect('index.php?c=rating&a=index');
			return;
		}

		$tempatList = $this->tempatMakan->getAll();
        
		$this->render('rating/edit', [
			'tempatList' => $tempatList,
			'data' => $data,
			'errors' => $_SESSION['errors'] ?? [],
			'old' => $_SESSION['old'] ?? [],
			'flash' => $this->getFlash(),
			'currentController' => 'rating'
		]);
		unset($_SESSION['errors'], $_SESSION['old']);
	}

	public function update() {
		// WEEK 8: Only manager and admin can edit
		RoleMiddleware::requirePermission('edit');
		
		$id = $_POST['id'] ?? null;
        
		if (!$id) {
			$this->setFlash('error', 'ID tidak ditemukan!');
			$this->redirect('index.php?c=rating&a=index');
			return;
		}

		// WEEK 7: CSRF Protection
		if (!Csrf::verifyToken()) {
			Csrf::abort(403, 'CSRF Token Invalid!');
			return;
		}

		// WEEK 7: Sanitize input
		$data = $_POST;
		$data['nama_pemberi'] = Sanitizer::name($data['nama_pemberi'] ?? '');

		// WEEK 7: Validasi menggunakan Validator class
		$validator = Validator::make($data);
		$validator->field('id_tempat', 'Tempat Makan')->required();
		$validator->field('nama_pemberi', 'Nama Pemberi')->required();
		$validator->field('nilai_rating', 'Nilai Rating')
			->required()
			->numeric()
			->between(1, 5);
		$validator->field('tanggal_rating', 'Tanggal Rating')
			->required()
			->dateFormat('Y-m-d');

		if ($validator->fails()) {
			$_SESSION['errors'] = $validator->getErrors();
			$_SESSION['old'] = $_POST;
			$this->redirect("index.php?c=rating&a=edit&id=$id");
			return;
		}

		$result = $this->rating->update($id, $data);
        
		if ($result) {
			$this->setFlash('success', 'Rating berhasil diupdate!');
		} else {
			$this->setFlash('error', 'Gagal mengupdate rating!');
		}
        
		$this->redirect('index.php?c=rating&a=index');
	}

	public function delete() {
		// WEEK 8: Only admin can delete
		RoleMiddleware::requirePermission('delete');
		
		$id = $_POST['id'] ?? null;
        
		if (!$id) {
			$this->setFlash('error', 'ID tidak ditemukan!');
			$this->redirect('index.php?c=rating&a=index');
			return;
		}

		$result = $this->rating->delete($id);
        
		if ($result) {
			$this->setFlash('success', 'Rating berhasil dihapus!');
		} else {
			$this->setFlash('error', 'Gagal menghapus rating!');
		}
        
		$this->redirect('index.php?c=rating&a=index');
	}
}