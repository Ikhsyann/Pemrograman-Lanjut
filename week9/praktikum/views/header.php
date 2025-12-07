<?php 
// WEEK 8: Load session and middleware
require_once __DIR__ . '/../app/Session/SessionManager.php';
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/Middleware/RoleMiddleware.php';

SessionManager::start();
$currentController = $currentController ?? ($_GET['c'] ?? ($_GET['page'] ?? 'home')); 

// Get user info if authenticated
$isAuthenticated = SessionManager::isAuthenticated();
$currentUser = $isAuthenticated ? SessionManager::getUser() : null;
$userRole = $isAuthenticated ? SessionManager::getRole() : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Ayam Geprek Balikpapan</title>
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			background: linear-gradient(135deg, #631d16 0%, #3d0f0b 100%);
			min-height: 100vh;
			padding: 20px;
			color: #fff;
			position: relative;
		}

		/* Fire Background Overlay */
		body::after {
			content: '';
			position: fixed;
			bottom: 0;
			left: 0;
			right: 0;
			height: 250px;
			background-image: url('/week9/praktikum/fire.png');
			background-repeat: repeat-x;
			background-position: bottom center;
			background-size: auto 200%;
			pointer-events: none;
			z-index: 1;
			opacity: 0.6;
		}

		.container {
			max-width: 1200px;
			margin: 0 auto;
			background: #2d0a07;
			border-radius: 15px;
			box-shadow: 0 10px 40px rgba(0,0,0,0.5);
			overflow: hidden;
			border: 1px solid #8b2e24;
			position: relative;
			z-index: 2;
		}

		.header {
			background: linear-gradient(135deg, #9e3a2e 0%, #631d16 100%);
			color: #ffffff;
			padding: 30px;
			border-bottom: 3px solid #c44536;
			position: relative;
		}

		.header h1 {
			font-size: 2.5em;
			margin-bottom: 10px;
			text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
			color: #ffffff;
			font-weight: 700;
		}

		.header p {
			font-size: 1.1em;
			opacity: 0.95;
			color: #ffd4cc;
		}

		/* WEEK 8: User Dropdown Menu */
		.user-dropdown {
			position: absolute;
			top: 20px;
			right: 30px;
		}

		.user-dropdown-toggle {
			background: rgba(99, 29, 22, 0.9);
			padding: 12px 20px;
			border-radius: 10px;
			border: 1px solid #c44536;
			cursor: pointer;
			display: flex;
			align-items: center;
			gap: 10px;
			transition: all 0.3s;
		}

		.user-dropdown-toggle:hover {
			background: rgba(158, 58, 46, 0.9);
			border-color: #d95b49;
		}

		.user-dropdown-toggle .user-name {
			color: #ffffff;
			font-weight: 600;
			font-size: 14px;
		}

		.user-dropdown-toggle .arrow {
			color: #ffd4cc;
			font-size: 12px;
			transition: transform 0.3s;
		}

		.user-dropdown.active .arrow {
			transform: rotate(180deg);
		}

		.user-dropdown-menu {
			position: absolute;
			top: 60px;
			right: 0;
			background: #2d0a07;
			border: 1px solid #c44536;
			border-radius: 10px;
			min-width: 220px;
			box-shadow: 0 5px 20px rgba(99, 29, 22, 0.6);
			display: none;
			z-index: 1000;
			overflow: hidden;
		}

		.user-dropdown.active .user-dropdown-menu {
			display: block;
			animation: slideDown 0.3s ease;
		}

		@keyframes slideDown {
			from {
				opacity: 0;
				transform: translateY(-10px);
			}
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		.user-dropdown-menu .menu-header {
			padding: 15px;
			border-bottom: 1px solid #8b2e24;
			background: #4a1410;
		}

		.user-dropdown-menu .menu-header .name {
			color: #ffffff;
			font-weight: 600;
			font-size: 14px;
			margin-bottom: 5px;
		}

		.user-dropdown-menu .menu-header .role-badge {
			display: inline-block;
			padding: 4px 10px;
			border-radius: 12px;
			font-size: 11px;
			font-weight: 600;
			text-transform: uppercase;
		}

		.role-badge.admin {
			background: linear-gradient(135deg, #631d16, #4a1410);
			color: #fff;
		}

		.role-badge.manager {
			background: linear-gradient(135deg, #9e3a2e, #7a2419);
			color: #fff;
		}

		.role-badge.staff {
			background: linear-gradient(135deg, #d95b49, #ba4738);
			color: #fff;
		}

		.user-dropdown-menu a {
			display: block;
			padding: 12px 15px;
			color: #ffd4cc;
			text-decoration: none;
			transition: all 0.3s;
			border-bottom: 1px solid #631d16;
		}

		.user-dropdown-menu a:hover {
			background: #4a1410;
			color: #ffffff;
			padding-left: 20px;
		}

		.user-dropdown-menu a:last-child {
			border-bottom: none;
		}

		.user-dropdown-menu a.logout {
			color: #ffb3b3;
		}

		.user-dropdown-menu a.logout:hover {
			background: #631d16;
			color: #ffffff;
		}

		.nav {
			background: #3d0f0b;
			padding: 0;
			display: flex;
			justify-content: center;
			flex-wrap: wrap;
			border-bottom: 2px solid #8b2e24;
		}

		.nav a {
			color: #ffd4cc;
			text-decoration: none;
			padding: 15px 25px;
			display: inline-block;
			transition: all 0.3s;
			font-weight: 500;
			border-bottom: 3px solid transparent;
		}

		.nav a:hover {
			background: #631d16;
			border-bottom-color: #c44536;
		}

		.nav a.active {
			background: #9e3a2e;
			border-bottom-color: #d95b49;
			color: #ffffff;
		}

		.content {
			padding: 30px;
			min-height: 400px;
			background: #2d0a07;
		}

		.alert {
			padding: 15px 20px;
			border-radius: 8px;
			margin-bottom: 20px;
			font-weight: 500;
			border-left: 4px solid;
		}

		.alert-success {
			background: #1a3d2f;
			color: #90ee90;
			border-color: #27ae60;
		}

		.alert-error {
			background: #631d16;
			color: #ffd4cc;
			border-color: #c44536;
		}

		.btn {
			padding: 10px 20px;
			border: none;
			border-radius: 5px;
			cursor: pointer;
			text-decoration: none;
			display: inline-block;
			font-weight: 500;
			transition: all 0.3s;
			border: 1px solid transparent;
			margin-right: 5px;
			margin-bottom: 5px;
			white-space: nowrap;
		}

		/* Action buttons in table cells */
		table td .btn {
			padding: 8px 15px;
			font-size: 13px;
			margin: 2px;
		}

		table td form {
			display: inline-block;
			margin: 0;
		}

		.btn-primary {
			background: #9e3a2e;
			color: #ffffff;
			border-color: #c44536;
		}

		.btn-primary:hover {
			background: #ba4738;
			border-color: #d95b49;
			box-shadow: 0 3px 10px rgba(158, 58, 46, 0.5);
		}

		.btn-warning {
			background: #d97706;
			color: #ffffff;
			border-color: #f59e0b;
		}

		.btn-warning:hover {
			background: #f59e0b;
			box-shadow: 0 3px 10px rgba(245, 158, 11, 0.4);
		}

		.btn-danger {
			background: #631d16;
			color: #ffffff;
			border-color: #8b2e24;
		}

		.btn-danger:hover {
			background: #7a2419;
			box-shadow: 0 3px 10px rgba(99, 29, 22, 0.5);
		}

		.btn-success {
			background: #2d5a3d;
			color: #ffffff;
			border-color: #3d7050;
		}

		.btn-success:hover {
			background: #3d7050;
			box-shadow: 0 3px 10px rgba(45, 90, 61, 0.4);
		}

		.btn-container {
			margin-bottom: 20px;
		}

		table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 20px;
			background: #2d0a07;
		}

		table th {
			background: #631d16;
			color: #ffffff;
			padding: 12px;
			text-align: left;
			border-bottom: 2px solid #8b2e24;
		}

		table td {
			padding: 12px;
			border-bottom: 1px solid #4a1410;
			color: #ffd4cc;
		}

		table tr:hover {
			background: #3d0f0b;
		}

		.card {
			background: #2d0a07;
			border: 1px solid #8b2e24;
			border-radius: 10px;
			padding: 20px;
			margin-bottom: 20px;
			box-shadow: 0 2px 5px rgba(99, 29, 22, 0.3);
		}

		.card h3 {
			color: #c44536;
			margin-bottom: 15px;
		}

		.card p {
			margin: 8px 0;
			color: #ffd4cc;
		}

		.no-data {
			text-align: center;
			padding: 40px;
			color: #ffd4cc;
		}

		.form-group {
			margin-bottom: 20px;
		}

		.form-group label {
			display: block;
			margin-bottom: 8px;
			font-weight: 600;
			color: #ffd4cc;
		}

		.form-group input,
		.form-group select,
		.form-group textarea {
			width: 100%;
			padding: 10px;
			border: 1px solid #8b2e24;
			border-radius: 5px;
			font-size: 14px;
			background: #2d0a07;
			color: #ffffff;
			transition: border-color 0.3s;
		}

		.form-group input:focus,
		.form-group select:focus,
		.form-group textarea:focus {
			outline: none;
			border-color: #c44536;
			box-shadow: 0 0 0 2px rgba(196, 69, 54, 0.2);
		}

		.form-group textarea {
			min-height: 100px;
			resize: vertical;
		}

		.error-text {
			color: #ff9999;
			font-size: 14px;
			margin-top: 5px;
		}

		.price {
			color: #5ce0a0;
			font-weight: bold;
		}

		.rating-stars {
			color: #fbbf24;
			font-size: 1.2em;
		}

		/* Pagination styles */
		.pagination {
			display: flex;
			justify-content: center;
			align-items: center;
			margin-top: 30px;
			gap: 5px;
		}

		.pagination a,
		.pagination span {
			padding: 8px 12px;
			border: 1px solid #8b2e24;
			border-radius: 5px;
			text-decoration: none;
			color: #ffd4cc;
			transition: all 0.3s;
			background: #3d0f0b;
		}

		.pagination a:hover {
			background: #631d16;
			color: #ffffff;
			border-color: #c44536;
		}

		.pagination .active {
			background: #9e3a2e;
			color: #ffffff;
			border-color: #c44536;
			font-weight: bold;
		}

		.pagination .disabled {
			color: #8b6e68;
			cursor: not-allowed;
			opacity: 0.5;
		}

		/* Search & Filter Form */
		.search-form {
			background: #2d0a07;
			padding: 20px;
			border-radius: 10px;
			margin-bottom: 20px;
			border: 1px solid #8b2e24;
		}

		.search-form input[type="text"],
		.search-form select {
			padding: 10px;
			border: 1px solid #8b2e24;
			border-radius: 5px;
			margin-right: 10px;
			background: #3d0f0b;
			color: #ffffff;
		}

		.search-form button {
			padding: 10px 20px;
		}

		.filter-row {
			display: flex;
			gap: 10px;
			flex-wrap: wrap;
			align-items: center;
		}

		.filter-row > * {
			flex: 1;
			min-width: 150px;
		}

		/* Fasilitas badges */
		.fasilitas-badge {
			display: inline-block;
			background: #9e3a2e;
			color: #ffffff;
			padding: 5px 10px;
			border-radius: 15px;
			font-size: 0.85em;
			margin: 3px;
			border: 1px solid #c44536;
		}

		.fasilitas-list {
			display: flex;
			flex-wrap: wrap;
			gap: 10px;
			margin-top: 10px;
		}

		.checkbox-group {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
			gap: 10px;
			margin-top: 10px;
		}

		.checkbox-group label {
			display: flex;
			align-items: center;
			gap: 8px;
			padding: 8px;
			border: 1px solid #8b2e24;
			border-radius: 5px;
			cursor: pointer;
			transition: all 0.3s;
			background: #2d0a07;
			color: #ffd4cc;
		}

		.checkbox-group label:hover {
			background: #3d0f0b;
			border-color: #c44536;
		}

		.checkbox-group input[type="checkbox"] {
			width: auto;
		}

		@media (max-width: 768px) {
			.header h1 {
				font-size: 1.8em;
			}
			
			.nav a {
				padding: 12px 15px;
				font-size: 0.9em;
			}

			table {
				font-size: 0.85em;
			}

			.filter-row {
				flex-direction: column;
			}

			.filter-row > * {
				width: 100%;
			}
		}
	</style>
</head>
<body>
	<div class="container">
		<div class="header">
			<h1>Ayam Geprek Balikpapan</h1>
			<p>Rekomendasi Tempat Ayam Geprek Enak di Balikpapan</p>
			
			<?php if ($isAuthenticated): ?>
			<!-- WEEK 8: User Dropdown Menu -->
			<div class="user-dropdown" id="userDropdown">
				<div class="user-dropdown-toggle" onclick="toggleUserDropdown()">
					<span class="user-name"><?= htmlspecialchars($currentUser['nama_lengkap']) ?></span>
					<span class="arrow">▼</span>
				</div>
				<div class="user-dropdown-menu">
					<div class="menu-header">
						<div class="name"><?= htmlspecialchars($currentUser['nama_lengkap']) ?></div>
						<span class="role-badge <?= strtolower($userRole) ?>">
							<?= ucfirst($userRole) ?>
						</span>
					</div>
					<?php if (RoleMiddleware::isAdmin()): ?>
					<a href="/week9/praktikum/index.php?page=users">Manajemen User</a>
					<?php endif; ?>
					<a href="/week9/praktikum/index.php?page=logout" class="logout" 
					   onclick="return confirm('Yakin ingin logout?')">
						Logout
					</a>
				</div>
			</div>

			<script>
				function toggleUserDropdown() {
					const dropdown = document.getElementById('userDropdown');
					dropdown.classList.toggle('active');
				}

				// Close dropdown when clicking outside
				document.addEventListener('click', function(event) {
					const dropdown = document.getElementById('userDropdown');
					if (!dropdown.contains(event.target)) {
						dropdown.classList.remove('active');
					}
				});
			</script>
			<?php endif; ?>
		</div>
        
		<div class="nav">
			<?php if ($isAuthenticated): ?>
				<!-- Dashboard Link -->
				<a href="/week9/praktikum/index.php?page=dashboard" 
				   class="<?= $currentController == 'dashboard' ? 'active' : '' ?>">
					Dashboard
				</a>
				
				<!-- Tempat Makan -->
				<a href="/week9/praktikum/index.php?c=tempat_makan&a=index" 
				   class="<?= $currentController == 'tempat_makan' ? 'active' : '' ?>">
					Tempat Makan
				</a>
				
				<!-- Menu -->
				<a href="/week9/praktikum/index.php?c=menu&a=index" 
				   class="<?= $currentController == 'menu' ? 'active' : '' ?>">
					Menu
				</a>
				
				<!-- Rating -->
				<a href="/week9/praktikum/index.php?c=rating&a=index" 
				   class="<?= $currentController == 'rating' ? 'active' : '' ?>">
					Rating
				</a>
				
				<!-- Restore (Manager & Admin only) -->
				<?php if (RoleMiddleware::isManagerOrAbove()): ?>
				<?php
					// WEEK 9: Get pending review count for Manager/Admin
					require_once __DIR__ . '/../models/TempatMakan.php';
					$tempModel = new TempatMakan();
					$pendingCount = $tempModel->countPendingReviews();
				?>
				<a href="/week9/praktikum/index.php?c=restore&a=index" 
				   class="<?= $currentController == 'restore' ? 'active' : '' ?>"
				   style="position: relative;">
					Restore
					<?php if ($pendingCount > 0): ?>
						<span style="position: absolute; top: -8px; right: -10px; background: #dc3545; color: #fff; 
						             font-size: 0.7em; font-weight: 700; padding: 2px 6px; border-radius: 10px; 
						             min-width: 18px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">
							<?= $pendingCount ?>
						</span>
					<?php endif; ?>
				</a>
				<?php endif; ?>
			<?php else: ?>
				<a href="/week9/praktikum/index.php?page=login">Login</a>
			<?php endif; ?>
		</div>
        
		<div class="content">