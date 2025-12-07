<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/TempatMakan.php';
require_once __DIR__ . '/../models/Lokasi.php';

class HomeController extends Controller {
	private $tempatMakan;
	private $lokasi;

	public function __construct() {
		$this->tempatMakan = new TempatMakan();
		$this->lokasi = new Lokasi();
	}

	public function index() {
		// Get search and sort parameters
		$search = $_GET['search'] ?? '';
		$sort_by = $_GET['sort_by'] ?? 'nama_tempat';
		$sort_order = $_GET['sort_order'] ?? 'ASC';
		$lokasi_filter = $_GET['lokasi'] ?? '';
		$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
		$perPage = 5;

		// Validasi sort_by
		$allowedSorts = ['nama_tempat', 'nama_kecamatan', 'telepon'];
		if (!in_array($sort_by, $allowedSorts)) {
			$sort_by = 'nama_tempat';
		}

		// Validasi sort_order
		$sort_order = strtoupper($sort_order) === 'DESC' ? 'DESC' : 'ASC';

		// Get total count for pagination
		$totalRows = $this->tempatMakan->countAll($search, $lokasi_filter);
		$pagination = $this->paginate($totalRows, $perPage, $page);

		// Ambil data dengan filter, sort, dan pagination
		$tempat = $this->tempatMakan->getAllWithDetails(
			$search, 
			$sort_by, 
			$sort_order, 
			$lokasi_filter,
			$perPage,
			$pagination['offset']
		);
        
		// Ambil semua lokasi untuk filter
		$lokasiList = $this->lokasi->getAll();
        
		// Build base URL untuk pagination
		$baseUrl = "index.php?c=home&a=index";
		if ($search) $baseUrl .= "&search=" . urlencode($search);
		if ($sort_by) $baseUrl .= "&sort_by={$sort_by}";
		if ($sort_order) $baseUrl .= "&sort_order={$sort_order}";
		if ($lokasi_filter) $baseUrl .= "&lokasi={$lokasi_filter}";

		// Render view home
		$this->render('index', [
			'tempat' => $tempat,
			'lokasiList' => $lokasiList,
			'search' => $search,
			'sort_by' => $sort_by,
			'sort_order' => $sort_order,
			'lokasi_filter' => $lokasi_filter,
			'pagination' => $pagination,
			'baseUrl' => $baseUrl,
			'paginationHtml' => $this->renderPagination($pagination, $baseUrl),
			'flash' => $this->getFlash(),
			'currentController' => 'home'
		]);
	}
}