<?php
// WEEK 8: Start session
require_once __DIR__ . '/app/Session/SessionManager.php';
SessionManager::start();

// Get page or controller dari URL
$page = $_GET['page'] ?? null;
$controller = $_GET['c'] ?? null;
$action = $_GET['a'] ?? 'index';

// WEEK 9: Redirect to login if accessing root without being authenticated
if ($controller === null && $page === null) {
	// Check if user is authenticated
	if (!SessionManager::isAuthenticated()) {
		header('Location: /week9/praktikum/index.php?page=login');
		exit;
	}
	// If authenticated, redirect to dashboard
	header('Location: /week9/praktikum/index.php?page=dashboard');
	exit;
}

// Set default controller if not specified
if ($controller === null) {
	$controller = 'home';
}

// WEEK 8: Handle authentication pages (no auth required)
if ($page === 'login') {
	require_once __DIR__ . '/controllers/AuthController.php';
	$authController = new AuthController();
	
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$authController->login();
	} else {
		$authController->showLoginForm();
	}
	exit;
}

if ($page === 'logout') {
	require_once __DIR__ . '/controllers/AuthController.php';
	$authController = new AuthController();
	$authController->logout();
	exit;
}

if ($page === 'register') {
	require_once __DIR__ . '/controllers/AuthController.php';
	$authController = new AuthController();
	
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$authController->register();
	} else {
		$authController->showRegisterForm();
	}
	exit;
}

// WEEK 8: Handle dashboard page
if ($page === 'dashboard') {
	require_once __DIR__ . '/controllers/DashboardController.php';
	$dashboardController = new DashboardController();
	$dashboardController->index();
	exit;
}

// WEEK 8: Handle user management pages (admin only)
if ($page === 'users') {
	require_once __DIR__ . '/controllers/UserController.php';
	$userController = new UserController();
	
	// Route based on action parameter
	$userAction = $_GET['a'] ?? 'index';
	
	if (method_exists($userController, $userAction)) {
		$userController->$userAction();
	} else {
		$userController->index();
	}
	exit;
}

// WEEK 8: Public pages that don't require authentication
$publicPages = ['home'];

// WEEK 8: Check authentication for protected pages only
if (!in_array($controller, $publicPages)) {
	require_once __DIR__ . '/app/Session/SessionGuard.php';
	SessionGuard::requireAuth();
}

// Mapping controller (HANYA 4 menu + restore + fasilitas)
$controllerMap = [
	'home' => 'HomeController',
	'tempat_makan' => 'TempatMakanController',
	'menu' => 'MenuController',
	'rating' => 'RatingController',
	'restore' => 'RestoreController', // untuk restore soft delete
	'fasilitas' => 'FasilitasController', // untuk kelola fasilitas tempat makan
	'lokasi' => 'LokasiController',
	'level_pedas' => 'LevelPedasController'
];

// Cek apakah controller ada
if (!isset($controllerMap[$controller])) {
	die("Controller tidak ditemukan!");
}

// Load controller
$controllerName = $controllerMap[$controller];
$controllerFile = __DIR__ . "/controllers/{$controllerName}.php";

if (!file_exists($controllerFile)) {
	die("File controller tidak ditemukan: {$controllerFile}");
}

require_once $controllerFile;

// Instantiate controller
$controllerObj = new $controllerName();

// Cek apakah method/action ada
if (!method_exists($controllerObj, $action)) {
	die("Action tidak ditemukan!");
}

// Jalankan action
$controllerObj->$action();