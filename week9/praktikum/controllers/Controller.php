<?php
// Base Controller
class Controller {
    
	// Render view dengan layout
	protected function render($view, $data = []) {
		extract($data);
		// Ensure common view variables are available
		if (!isset($currentController)) {
			$currentController = $_GET['c'] ?? 'home';
		}

		if (!isset($flash)) {
			$flash = $this->getFlash();
		}

		// Resolve paths
		$viewsDir = realpath(__DIR__ . '/../views');
		$headerFile = $viewsDir . '/header.php';
		$viewFile = $viewsDir . '/' . $view . '.php';
		$footerFile = $viewsDir . '/footer.php';

		// Include header
		if ($viewsDir && file_exists($headerFile)) {
			include $headerFile;
		} else {
			echo "<div style='color: red;'>Header file not found: {$headerFile}</div>";
		}

		// Include view content
		if (file_exists($viewFile)) {
			include $viewFile;
		} else {
			echo "<div style='color: red;'>View not found: {$view}</div>";
		}

		// Include footer
		if ($viewsDir && file_exists($footerFile)) {
			include $footerFile;
		} else {
			echo "<div style='color: red;'>Footer file not found: {$footerFile}</div>";
		}
	}

	// Set flash message
	protected function setFlash($type, $message) {
		$_SESSION['flash'] = [
			'type' => $type,
			'message' => $message
		];
	}

	// Get flash message
	protected function getFlash() {
		if (isset($_SESSION['flash'])) {
			$flash = $_SESSION['flash'];
			unset($_SESSION['flash']);
			return $flash;
		}
		return null;
	}

	// Redirect
	protected function redirect($url) {
		header("Location: $url");
		exit;
	}

	// Pagination helper
	protected function paginate($totalRows, $perPage = 5, $currentPage = 1) {
		$totalPages = ceil($totalRows / $perPage);
		$currentPage = max(1, min($currentPage, $totalPages));
		$offset = ($currentPage - 1) * $perPage;

		return [
			'total_rows' => $totalRows,
			'per_page' => $perPage,
			'current_page' => $currentPage,
			'total_pages' => $totalPages,
			'offset' => $offset,
			'has_prev' => $currentPage > 1,
			'has_next' => $currentPage < $totalPages
		];
	}

	// Generate pagination HTML
	protected function renderPagination($pagination, $baseUrl) {
		if ($pagination['total_pages'] <= 1) return '';

		$html = '<div class="pagination">';
		
		// Previous
		if ($pagination['has_prev']) {
			$prevPage = $pagination['current_page'] - 1;
			$html .= "<a href='{$baseUrl}&page={$prevPage}'>← Prev</a>";
		} else {
			$html .= "<span class='disabled'>← Prev</span>";
		}

		// Page numbers
		for ($i = 1; $i <= $pagination['total_pages']; $i++) {
			if ($i == $pagination['current_page']) {
				$html .= "<span class='active'>{$i}</span>";
			} else {
				$html .= "<a href='{$baseUrl}&page={$i}'>{$i}</a>";
			}
		}

		// Next
		if ($pagination['has_next']) {
			$nextPage = $pagination['current_page'] + 1;
			$html .= "<a href='{$baseUrl}&page={$nextPage}'>Next →</a>";
		} else {
			$html .= "<span class='disabled'>Next →</span>";
		}

		$html .= '</div>';
		return $html;
	}
}