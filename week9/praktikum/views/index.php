<?php if (isset($flash) && is_array($flash) && isset($flash['type']) && isset($flash['message'])): ?>
	<div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
		<?= htmlspecialchars($flash['message']) ?>
	</div>
<?php endif; ?>

<h2 style="color: #e0e0e0; margin-bottom: 20px;">Cari Tempat Ayam Geprek Favorit Anda</h2>

<!-- Search & Filter Form -->
<div class="search-form">
	<form method="GET" action="index.php">
		<input type="hidden" name="c" value="home">
		<input type="hidden" name="a" value="index">
		
		<div class="filter-row">
			<div>
				<input type="text" 
					   name="search" 
					   placeholder="Cari nama tempat, alamat, telepon..." 
					   value="<?= htmlspecialchars($search) ?>"
					   style="width: 100%;">
			</div>

			<div>
				<select name="lokasi" style="width: 100%;">
					<option value="">Semua Kecamatan</option>
					<?php foreach ($lokasiList as $lok): ?>
						<option value="<?= $lok['id'] ?>" <?= $lokasi_filter == $lok['id'] ? 'selected' : '' ?>>
							<?= htmlspecialchars($lok['nama_kecamatan']) ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div>
				<select name="sort_by" style="width: 100%;">
					<option value="nama_tempat" <?= $sort_by == 'nama_tempat' ? 'selected' : '' ?>>
						Urutkan: Nama Tempat
					</option>
					<option value="nama_kecamatan" <?= $sort_by == 'nama_kecamatan' ? 'selected' : '' ?>>
						Urutkan: Kecamatan
					</option>
					<option value="telepon" <?= $sort_by == 'telepon' ? 'selected' : '' ?>>
						Urutkan: Telepon
					</option>
				</select>
			</div>

			<div>
				<select name="sort_order" style="width: 100%;">
					<option value="ASC" <?= $sort_order == 'ASC' ? 'selected' : '' ?>>A-Z (Naik)</option>
					<option value="DESC" <?= $sort_order == 'DESC' ? 'selected' : '' ?>>Z-A (Turun)</option>
				</select>
			</div>

			<div>
				<button type="submit" class="btn btn-primary" style="width: 100%;">Cari</button>
			</div>

			<?php if ($search || $lokasi_filter): ?>
			<div>
				<a href="index.php?c=home&a=index" class="btn btn-danger" style="width: 100%;">Reset</a>
			</div>
			<?php endif; ?>
		</div>
	</form>
</div>

<!-- Info hasil pencarian -->
<?php if ($search || $lokasi_filter): ?>
<div style="background: #e3f2fd; padding: 10px 15px; border-radius: 5px; margin-bottom: 20px;">
	<strong>Hasil pencarian:</strong> 
	<?php if ($search): ?>
		untuk "<em><?= htmlspecialchars($search) ?></em>"
	<?php endif; ?>
	<?php if ($lokasi_filter): ?>
		di kecamatan <em><?php 
			$selectedLok = array_filter($lokasiList, fn($l) => $l['id'] == $lokasi_filter);
			echo htmlspecialchars(reset($selectedLok)['nama_kecamatan'] ?? '');
		?></em>
	<?php endif; ?>
	- Ditemukan <strong><?= $pagination['total_rows'] ?></strong> tempat
</div>
<?php endif; ?>

<?php if (empty($tempat)): ?>
	<div class="no-data">
		<h3>Tidak ada data tempat makan ditemukan</h3>
		<?php if ($search || $lokasi_filter): ?>
			<p>Coba ubah kata kunci atau filter pencarian Anda</p>
		<?php else: ?>
			<p>Silakan tambahkan data tempat makan terlebih dahulu</p>
		<?php endif; ?>
	</div>
<?php else: ?>
	<?php foreach ($tempat as $t): ?>
		<div class="card">
			<h3><?= htmlspecialchars($t['nama_tempat']) ?></h3>
			<p><strong>Alamat:</strong> <?= htmlspecialchars($t['alamat']) ?></p>
			<p><strong>Kecamatan:</strong> <?= htmlspecialchars($t['nama_kecamatan']) ?></p>
			<p><strong>Telepon:</strong> <?= htmlspecialchars($t['telepon']) ?></p>
			<p><strong>Jam Operasional:</strong> 
				<?= date('H:i', strtotime($t['jam_buka'])) ?> - <?= date('H:i', strtotime($t['jam_tutup'])) ?>
			</p>
			
			<?php
			// Show action buttons only for authenticated users
			require_once __DIR__ . '/../app/Session/SessionManager.php';
			SessionManager::start();
			
			// Check authentication properly
			$isAuthenticated = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
			
			if ($isAuthenticated):
				require_once __DIR__ . '/../app/Middleware/RoleMiddleware.php';
			?>
				<div style="margin-top: 15px;">
					<?php if (RoleMiddleware::canEdit()): ?>
						<a href="index.php?c=tempat_makan&a=edit&id=<?= $t['id'] ?>" class="btn btn-warning">✏️ Edit</a>
					<?php endif; ?>
					<a href="index.php?c=fasilitas&a=view&id=<?= $t['id'] ?>" class="btn btn-primary">🏢 Lihat Fasilitas</a>
				</div>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>

	<!-- Pagination -->
	<?= $paginationHtml ?>
<?php endif; ?>