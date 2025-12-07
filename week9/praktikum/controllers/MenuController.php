<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/TempatMakan.php';
require_once __DIR__ . '/../models/LevelPedas.php';

// WEEK 8: Authentication & Authorization
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/Middleware/RoleMiddleware.php';

class MenuController extends Controller {
	private $menu;
	private $tempatMakan;
	private $levelPedas;

	public function __construct() {
		// WEEK 8: Require authentication
		$authMiddleware = new AuthMiddleware();
		$authMiddleware->handle();
		
		$this->menu = new Menu();
		$this->tempatMakan = new TempatMakan();
		$this->levelPedas = new LevelPedas();
	}

	public function index() {
		// WEEK 8: All roles can view
		RoleMiddleware::requirePermission('view');
		$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
		$perPage = 5;

		// Get total count
		$totalRows = $this->menu->countAll();
		$pagination = $this->paginate($totalRows, $perPage, $page);

		// Get data dengan pagination
		$data = $this->menu->getAllWithDetailsPaginated($perPage, $pagination['offset']);
		
		$baseUrl = "index.php?c=menu&a=index";

		$this->render('menu/index', [
			'data' => $data,
			'pagination' => $pagination,
			'paginationHtml' => $this->renderPagination($pagination, $baseUrl),
			'flash' => $this->getFlash(),
			'currentController' => 'menu'
		]);
	}

	public function create() {
		// WEEK 8: Only manager and admin can create
		RoleMiddleware::requirePermission('create');
		
		$tempatList = $this->tempatMakan->getAll();
		$levelList = $this->levelPedas->getAll();
        
		$this->render('menu/edit', [
			'tempatList' => $tempatList,
			'levelList' => $levelList,
			'data' => null,
			'errors' => $_SESSION['errors'] ?? [],
			'old' => $_SESSION['old'] ?? [],
			'flash' => $this->getFlash(),
			'currentController' => 'menu'
		]);
		unset($_SESSION['errors'], $_SESSION['old']);
	}

	public function store() {
		// WEEK 8: Only manager and admin can create
		RoleMiddleware::requirePermission('create');
		
		$errors = $this->menu->validate($_POST);
        
		if (!empty($errors)) {
			$_SESSION['errors'] = $errors;
			$_SESSION['old'] = $_POST;
			$this->redirect('index.php?c=menu&a=create');
			return;
		}

		$result = $this->menu->create($_POST);
        
		if ($result) {
			$this->setFlash('success', 'Data menu berhasil ditambahkan!');
		} else {
			$this->setFlash('error', 'Gagal menambahkan data menu!');
		}
        
		$this->redirect('index.php?c=menu&a=index');
	}

	public function edit() {
		// WEEK 8: Only manager and admin can edit
		RoleMiddleware::requirePermission('edit');
		
		$id = $_GET['id'] ?? null;
        
		if (!$id) {
			$this->setFlash('error', 'ID tidak ditemukan!');
			$this->redirect('index.php?c=menu&a=index');
			return;
		}

		$data = $this->menu->find($id);
        
		if (!$data) {
			$this->setFlash('error', 'Data tidak ditemukan!');
			$this->redirect('index.php?c=menu&a=index');
			return;
		}

		$tempatList = $this->tempatMakan->getAll();
		$levelList = $this->levelPedas->getAll();
        
		$this->render('menu/edit', [
			'tempatList' => $tempatList,
			'levelList' => $levelList,
			'data' => $data,
			'errors' => $_SESSION['errors'] ?? [],
			'old' => $_SESSION['old'] ?? [],
			'flash' => $this->getFlash(),
			'currentController' => 'menu'
		]);
		unset($_SESSION['errors'], $_SESSION['old']);
	}

	public function update() {
		// WEEK 8: Only manager and admin can edit
		RoleMiddleware::requirePermission('edit');
		
		$id = $_POST['id'] ?? null;
        
		if (!$id) {
			$this->setFlash('error', 'ID tidak ditemukan!');
			$this->redirect('index.php?c=menu&a=index');
			return;
		}

		$errors = $this->menu->validate($_POST);
        
		if (!empty($errors)) {
			$_SESSION['errors'] = $errors;
			$_SESSION['old'] = $_POST;
			$this->redirect("index.php?c=menu&a=edit&id=$id");
			return;
		}

		$result = $this->menu->update($id, $_POST);
        
		if ($result) {
			$this->setFlash('success', 'Data menu berhasil diupdate!');
		} else {
			$this->setFlash('error', 'Gagal mengupdate data menu!');
		}
        
		$this->redirect('index.php?c=menu&a=index');
	}

	public function delete() {
		// WEEK 8: Only admin can delete
		RoleMiddleware::requirePermission('delete');
		
		$id = $_POST['id'] ?? null;
        
		if (!$id) {
			$this->setFlash('error', 'ID tidak ditemukan!');
			$this->redirect('index.php?c=menu&a=index');
			return;
		}

		$result = $this->menu->delete($id);
        
		if ($result) {
			$this->setFlash('success', 'Data menu berhasil dihapus!');
		} else {
			$this->setFlash('error', 'Gagal menghapus data menu!');
		}
        
		$this->redirect('index.php?c=menu&a=index');
	}
}